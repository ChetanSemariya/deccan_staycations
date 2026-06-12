<?php

namespace App\Services;

use App\Models\OtpVerification;

class OtpService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    
    public function sendOtp(string $mobileNumber): int
    {
        $otp = rand(100000, 999999);

        OtpVerification::updateOrCreate(
            ['mobile_number' => $mobileNumber],
            [
                'otp' => $otp,
                'expires_at' => now()->addMinutes(10),
            ]
        );

        return $otp;
    }
}