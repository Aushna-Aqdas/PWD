<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CaptchaController extends Controller
{
    public function generateCaptcha()
    {
        // Generate a 6-character code
        $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
        Session::put('captcha_code', $code);
        Session::put('captcha_time', now());

        // Image dimensions
        $width = 200;
        $height = 60;
        $image = imagecreatetruecolor($width, $height);

        // Colors
        $bgColor = imagecolorallocate($image, 230, 240, 245); // Light blue background
        $textColor = imagecolorallocate($image, 0, 0, 0); // Black text for maximum contrast
        $borderColor = imagecolorallocate($image, 150, 150, 150); // Gray border
        $noiseColor = imagecolorallocate($image, 200, 210, 215); // Subtle noise matching background

        // Background fill
        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

        // Add minimal noise (dots only)
        for ($i = 0; $i < 100; $i++) {
            imagesetpixel($image, rand(0, $width), rand(0, $height), $noiseColor);
        }

        // Add border
        imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);

        // Font (Super Rugged only)
        $font = public_path('/fonts/Super Rugged.ttf');

        // Add CAPTCHA text with random positioning
        $x = 20;
        foreach (str_split($code) as $char) {
            $fontSize = 24;
            // Randomly shift position
            $xOffset = rand(-5, 5); // Left or right
            $yOffset = rand(-5, 5); // Up or down
            $xPos = $x + $xOffset;
            $yPos = 45 + $yOffset;
            imagettftext($image, $fontSize, 0, $xPos, $yPos, $textColor, $font, $char);
            $x += 30; // Fixed base spacing
        }

        // Output image (no distortion)
        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }

    public function getCaptchaCode()
    {
        $code = Session::get('captcha_code');
        if (!$code) {
            return response()->json(['error' => 'CAPTCHA code not found'], 404);
        }
        return response()->json(['code' => $code]);
    }

    public function validateCaptcha(Request $request)
    {
        $request->validate([
            'captcha' => ['required', function ($attribute, $value, $fail) {
                $stored = Session::pull('captcha_code');
                $generatedAt = Session::pull('captcha_time');

                if (!$stored || strtolower($value) !== strtolower($stored)) {
                    $fail('The CAPTCHA is incorrect.');
                    return;
                }

                if (!$generatedAt || now()->diffInSeconds($generatedAt) > 120) {
                    $fail('The CAPTCHA has expired. Please refresh and try again.');
                }
            }],
        ]);

        return back()->with('success', 'CAPTCHA passed!');
    }
}
