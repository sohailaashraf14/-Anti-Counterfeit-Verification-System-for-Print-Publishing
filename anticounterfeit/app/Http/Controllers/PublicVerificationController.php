<?php

namespace App\Http\Controllers;

use App\Services\VerificationService;
use Illuminate\Http\Request;

class PublicVerificationController extends Controller
{
    public function __construct(
        private VerificationService $verificationService
    ) {}

    public function verify(string $token, Request $request)
    {
        $result = $this->verificationService->verify($token, $request);

        return view('verify.result', compact('result'));
    }
}
