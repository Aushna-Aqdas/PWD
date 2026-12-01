<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HcVerifier extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'hc_verifier';

    /**
     * Predefined mapping of hc_verifier verification_status to user-friendly remarks.
     */
    public static $statusMapping = [
        'Verified' => [
            'en' => 'Your verification has been successfully completed by the Field Verifier. Your application is now pending approval from the Deputy Director. Please wait for further updates.',
            'ur' => 'فیلڈ ویریفائر کی جانب سے آپ کی تصدیق کامیابی سے مکمل ہو چکی ہے۔ آپ کی درخواست اب ڈپٹی ڈائریکٹر کی منظوری کے لیے زیرِ التواء ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Not Found' => [
            'en' => 'During verification status submitted by verifier not found.',
            'ur' => 'تصدیق کے دوران فیلڈ ویریفائر کی جانب سے جمع کروایا گیا اسٹیٹس: موجود نہیں پائے گئے۔'
        ],
        'Died' => [
            'en' => 'You have been marked as deceased by the Field Verifier.',
            'ur' => 'فیلڈ ویریفائر کی جانب سے انتقال درج کیا گیا ہے۔'
        ],
        'Not Verified' => [
            'en' => 'You have not been verified as eligible for the Himmat Card by the Field Verifier.',
            'ur' => 'فیلڈ ویریفائر کی جانب سے ہمت کارڈ کے لیے آپ کی اہلیت کی تصدیق نہیں ہو سکی۔'
        ],
        'In Progress' => [
            'en' => 'Your verification process is currently in progress with the Field Verifier.',
            'ur' => 'فیلڈ ویریفائر کی جانب سے آپ کی تصدیق کا عمل جاری ہے۔'
        ],
        'Not Disabled' => [
            'en' => 'You have been marked as not disabled by the Field Verifier. You are not eligible.',
            'ur' => 'فیلڈ ویریفائر کی جانب سے معذوری کی تصدیق نہیں ہو سکی، لہٰذا آپ ہمت کارڈ کے اہل نہیں ہیں۔'
        ],
    ];

    /**
     * Legacy / alternate status mappings
     */
    public static $legacyMapping = [
        'itself not eligible' => 'Not Verified',
        'not in my school'     => 'Not Found',
    ];

    /**
     * Default remark when verification_status does not match any predefined status.
     */
    public static $defaultRemark = [
        'en' => 'Field verification is under process.',
        'ur' => 'فیلڈ ویریفکیشن پر کارروائی جاری ہے۔'
    ];

    /**
     * Map a raw verification_status to a user-friendly remark.
     *
     * @param string|null $status
     * @param string $format 'en' (default: exact English text), 'ur', 'bilingual', 'all'
     * @return string|array
     */
    public static function getUserFriendlyRemark($status, $format = 'en')
    {
        $raw = trim((string)$status);
        $clean = rtrim($raw, '.!');
        $lower = strtolower($clean);

        $matched = null;

        // 1. Direct case-insensitive match against predefined keys
        foreach (self::$statusMapping as $key => $remark) {
            if (strcasecmp($clean, $key) === 0 || strcasecmp($lower, strtolower($key)) === 0) {
                $matched = $remark;
                break;
            }
        }

        // 2. Legacy alias mapping check
        if (!$matched && isset(self::$legacyMapping[$lower])) {
            $mappedKey = self::$legacyMapping[$lower];
            $matched = self::$statusMapping[$mappedKey] ?? null;
        }

        // 3. Substring / partial keyword matching
        if (!$matched && !empty($lower)) {
            if ($lower === 'verified' || (stripos($lower, 'verified') !== false && stripos($lower, 'not') === false)) {
                $matched = self::$statusMapping['Verified'];
            } elseif (stripos($lower, 'not found') !== false) {
                $matched = self::$statusMapping['Not Found'];
            } elseif (stripos($lower, 'died') !== false || stripos($lower, 'deceased') !== false) {
                $matched = self::$statusMapping['Died'];
            } elseif (stripos($lower, 'not verified') !== false || stripos($lower, 'unverified') !== false) {
                $matched = self::$statusMapping['Not Verified'];
            } elseif (stripos($lower, 'in progress') !== false || stripos($lower, 'pending') !== false) {
                $matched = self::$statusMapping['In Progress'];
            } elseif (stripos($lower, 'not disabled') !== false) {
                $matched = self::$statusMapping['Not Disabled'];
            }
        }

        // 4. Fallback if no match found
        if (!$matched) {
            if (!empty($raw)) {
                $matched = [
                    'en' => 'Field verification status: ' . $raw . '.',
                    'ur' => 'فیلڈ ویریفکیشن اسٹیٹس: ' . $raw . '۔'
                ];
            } else {
                $matched = self::$defaultRemark;
            }
        }

        $bilingual = $matched['en'] . ' / ' . $matched['ur'];

        switch (strtolower($format)) {
            case 'ur':
            case 'urdu':
                return $matched['ur'];
            case 'bilingual':
            case 'both':
                return $bilingual;
            case 'all':
            case 'array':
                return [
                    'en'        => $matched['en'],
                    'ur'        => $matched['ur'],
                    'bilingual' => $bilingual
                ];
            case 'en':
            case 'english':
            default:
                return $matched['en'];
        }
    }
}

