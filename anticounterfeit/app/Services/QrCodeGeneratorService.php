<?php

namespace App\Services;

use App\Models\Document;
use App\Models\QrCode;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeFacade;
use Illuminate\Support\Facades\Storage;

class QrCodeGeneratorService
{
    public function __construct(
        private TokenGeneratorService $tokenService
    ) {}

    /**
     * Generate a QR code for a document and save it to storage.
     * Returns the QrCode model.
     */
    public function generate(Document $document, string $format = 'png'): QrCode
    {
        $verificationUrl = $this->tokenService->buildVerificationUrl($document);

        // Generate QR code with high error correction (H = 30%)
        // High error correction means the QR still works even if 30% is damaged
        $qrImage = QrCodeFacade::format($format)
            ->size(400)
            ->errorCorrection('H')       // High — best for printed materials
            ->margin(2)
            ->color(0, 0, 0)             // Black on white — best print contrast
            ->backgroundColor(255, 255, 255)
            ->generate($verificationUrl);

        // Save to storage
        $path = "qrcodes/{$document->publisher_id}/{$document->id}.{$format}";
        Storage::disk('public')->put($path, $qrImage);

        // Save the QrCode record
        return QrCode::updateOrCreate(
            ['document_id' => $document->id],
            [
                'qr_image_path' => $path,
                'qr_format'     => $format,
                'embedded_url'  => $verificationUrl,
                'generated_at'  => now(),
            ]
        );
    }

    /**
     * Generate a print-ready PDF sheet with the QR code + document details.
     * Publishers download this and send it to the print shop.
     */
    public function generatePrintSheet(Document $document): string
    {
        // Ensure QR code exists
        if (! $document->qrCode) {
            $this->generate($document);
            $document->refresh();
        }

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.print-sheet', compact('document'));

        $pdfPath = "print-sheets/{$document->publisher_id}/{$document->serial_number}.pdf";
        Storage::disk('public')->put($pdfPath, $pdf->output());

        return $pdfPath;
    }

    /**
     * Bulk generate QR codes for multiple documents.
     * Dispatches a queue job so it doesn't block the HTTP request.
     */
    public function generateBatch(array $documentIds): void
    {
        dispatch(new \App\Jobs\GenerateQrCodeBatch($documentIds));
    }
}
