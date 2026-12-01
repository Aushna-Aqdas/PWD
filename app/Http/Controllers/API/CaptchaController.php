<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
    
class CaptchaController extends Controller
{
    public function generateCaptcha()
{
    // Generate a 6-character code (letters and digits only)
    $code = substr(str_shuffle('abcdefghjklmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6);
    Session::put('captcha_code', $code);
    Session::put('captcha_time', now());

    // Image dimensions
    $width = 200;
    $height = 60;
    $image = imagecreatetruecolor($width, $height);

    // Colors
    $bgColor = imagecolorallocate($image, 255, 255, 255); // White background
    $textColor = imagecolorallocate($image, rand(0, 200), rand(0, 200), rand(0, 200)); // Random dark-ish color for text

    // Fill background with white
    imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

    // Font paths (choose from available fonts)
    $fontPaths = [
        public_path('/fonts/Super Rugged.ttf'),
        public_path('/fonts/Zebrawood-Regular.otf'),
        public_path('/fonts/Creepster-Regular.ttf'),
    ];
    // Choose a random available font
    $font = file_exists($fontPaths[0]) ? $fontPaths[array_rand($fontPaths)] : $fontPaths[0];

    // Add CAPTCHA text with random positioning
    $x = 20;
    foreach (str_split($code) as $char) {
        $angle = rand(-15, 15); // Random angle for slight skewing
        $fontSize = rand(22, 28); // Random font size
        $y = rand(35, 50); // Random Y position
        imagettftext($image, $fontSize, $angle, $x, $y, $textColor, $font, $char);
        $x += rand(25, 35); // Random spacing between characters
    }

    // Capture output to buffer
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();

    // Clean up resources
    imagedestroy($image);

    // Base64 encode image
    $base64 = base64_encode($imageData);

    // Return JSON response with CAPTCHA image and code
    return response()->json([
        'captcha' => 'data:image/png;base64,' . $base64,
        'captcha_id' => session()->getId(),
        'code' => session::get('captcha_code'),
        'time' => session::get('captcha_time'),
    ]);
}

    // Inside your Laravel Controller
    

    public function validateCaptcha(Request $request)
{
    $captcha = $request->input('captcha');
    $stored = $request->input('captcha_code');
    $generatedAtRaw = $request->input('captcha_time');
   
    if (!$captcha || !$stored || !$generatedAtRaw) {
        return response()->json([
            'success' => false,
            'message' => 'Required fields are missing.',
        ], 400);
    }

    if (strtolower($captcha) !== strtolower($stored)) {
        return response()->json([
            'success' => false,
            'message' => 'The CAPTCHA is incorrect.',
        ], 400);
    }

    try {
        $generatedAt = \Carbon\Carbon::parse($generatedAtRaw);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid timestamp format.',
        ], 400);
    }

    if (now()->diffInSeconds($generatedAt) > 120) {
        return response()->json([
            'success' => false,
            'message' => 'The CAPTCHA has expired. Please refresh and try again.',
        ], 400);
    }

    return response()->json([
        'success' => true,
        'message' => 'CAPTCHA passed!',
    ], 200);
}

}
