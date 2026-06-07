<!-- resources/views/verify/result.blade.php -->
<!-- This is the most important UI — optimised for mobile (phone camera scan) -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document Verification</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md mx-auto">

    {{-- Status Card --}}
    @if($result['status'] === 'authentic')
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            {{-- Green header --}}
            <div class="bg-green-500 px-6 py-8 text-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">AUTHENTIC</h1>
                <p class="text-green-100 mt-1">This document is genuine</p>
            </div>

            {{-- Document Details --}}
            <div class="p-6 space-y-4">
                <div class="flex justify-between items-center py-3 border-b">
                    <span class="text-gray-500 text-sm">Document Title</span>
                    <span class="font-semibold text-gray-900">{{ $result['document']->title }}</span>
                </div>
                <div class="flex justify-between items-center py-3 border-b">
                    <span class="text-gray-500 text-sm">Serial Number</span>
                    <span class="font-mono text-sm font-bold text-gray-900">
                        {{ $result['document']->serial_number }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-3 border-b">
                    <span class="text-gray-500 text-sm">Publisher</span>
                    <span class="font-semibold text-gray-900">
                        {{ $result['document']->publisher->name }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-3 border-b">
                    <span class="text-gray-500 text-sm">Type</span>
                    <span class="font-semibold text-gray-900">
                        {{ $result['document']->documentType->name }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-3 border-b">
                    <span class="text-gray-500 text-sm">Total Verifications</span>
                    <span class="font-semibold text-gray-900">
                        {{ $result['document']->scanCount() }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="text-gray-500 text-sm">Verified At</span>
                    <span class="font-semibold text-gray-900">{{ now()->format('d M Y, H:i') }}</span>
                </div>

                {{-- Extra metadata from JSON field --}}
                @foreach($result['document']->metadata ?? [] as $key => $value)
                    <div class="flex justify-between items-center py-3 border-t">
                        <span class="text-gray-500 text-sm">{{ ucfirst($key) }}</span>
                        <span class="font-semibold text-gray-900">{{ $value }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Publisher branding --}}
            <div class="bg-gray-50 px-6 py-4 text-center">
                <p class="text-xs text-gray-400">
                    Verified by {{ config('app.name') }} Anti-Counterfeit System
                </p>
            </div>
        </div>

    @elseif($result['status'] === 'revoked')
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-red-600 px-6 py-8 text-center">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">REVOKED</h1>
                <p class="text-red-100 mt-1">{{ $result['message'] }}</p>
            </div>
            <div class="p-6 text-center">
                <p class="text-gray-600">
                    This document has been officially revoked by the publisher.
                    Do not accept it as valid.
                </p>
            </div>
        </div>

    @elseif($result['status'] === 'expired')
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-yellow-500 px-6 py-8 text-center">
                <h1 class="text-2xl font-bold text-white">EXPIRED</h1>
                <p class="text-yellow-100 mt-1">This document's validity period has ended.</p>
            </div>
        </div>

    @else
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="bg-gray-800 px-6 py-8 text-center">
                <h1 class="text-2xl font-bold text-white">NOT FOUND</h1>
                <p class="text-gray-300 mt-1">This document does not exist in our system.</p>
            </div>
        </div>
    @endif

</div>

</body>
</html>
