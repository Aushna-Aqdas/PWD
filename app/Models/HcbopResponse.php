<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HcbopResponse extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'hcbop_responses';

    /**
     * Predefined mapping of Bank of Punjab (BOP) account opening errors to user-friendly remarks.
     */
    public static $errorMapping = [
        'Invalid Mobile Number' => [
            'en' => "During account opening process Error from bop side’s your mobile no is invalid, Please visit the nearest Social Welfare office to correct your phone number.",
            'ur' => 'بینک آف پنجاب کی جانب سے اکاؤنٹ اوپننگ کے عمل میں اعتراض: آپ کا موبائل نمبر درست نہیں ہے۔ اپنا فون نمبر درست کروانے کے لیے برائے مہربانی قریبی سوشل ویلفیئر دفتر سے رجوع کریں۔'
        ],
        'Mobile number already used for another CNIC' => [
            'en' => 'Your mobile number is already registered against another CNIC. So please visit your nearest Social Welfare office for correction of mobile number.',
            'ur' => 'آپ کا موبائل نمبر پہلے سے کسی دوسرے شناختی کارڈ پر رجسٹرڈ ہے۔ برائے مہربانی موبائل نمبر کی درستی کے لیے قریبی سوشل ویلفیئر دفتر سے رجوع کریں۔'
        ],
        'The provided CNIC is in negative list' => [
            'en' => 'Your record is included in the negative list; therefore, you are not eligible for the Himmat Card.',
            'ur' => 'آپ کا ریکارڈ منفی فہرست (Negative List) میں شامل ہے، اس لیے آپ ہمت کارڈ کے اہل نہیں ہیں۔'
        ],
        'Citizen number is not verified' => [
            'en' => 'Your data not match in nadra record please visit the social welfare office for data correction.',
            'ur' => 'آپ کے کوائف نادرا ریکارڈ سے مطابقت نہیں رکھتے۔ ڈیٹا کی درستی کے لیے برائے مہربانی سوشل ویلفیئر دفتر سے رجوع کریں۔'
        ],
        'New identity card has been issued against this citizen number' => [
            'en' => 'A new CNIC has been issued against your previous identity card. Kindly visit NADRA to verify your record and get your previous CNIC blocked. Please update your latest CNIC details for further processing.',
            'ur' => 'آپ کے سابقہ شناختی کارڈ کے بدلے نیا شناختی کارڈ جاری ہو چکا ہے۔ برائے مہربانی نادرا سے اپنے ریکارڈ کی تصدیق کروائیں اور سابقہ کارڈ بلاک کروائیں، اور مزید کارروائی کے لیے نئے شناختی کارڈ کے کوائف اپ ڈیٹ کروائیں۔'
        ],
        'Incorrect issue date' => [
            'en' => 'Your date provided by the verifier is not correct please visit the social welfare for correction.',
            'ur' => 'ویریفائر کی جانب سے فراہم کردہ تاریخ درست نہیں ہے۔ درستی کے لیے برائے مہربانی سوشل ویلفیئر دفتر سے رجوع کریں۔'
        ],
        'CNIC does not exist in NADRA database' => [
            'en' => 'Your CNIC does not exist in NADRA records. Please verify your information with NADRA, and please visit SWBM office for correction.',
            'ur' => 'آپ کا شناختی کارڈ نادرا کے ریکارڈ میں موجود نہیں ہے۔ برائے مہربانی نادرا سے تصدیق کروائیں اور درستی کے لیے سوشل ویلفیئر (SWBM) دفتر سے رجوع کریں۔'
        ],
        'BLB account already exist with same A/C class' => [
            'en' => 'Your account opening process is in progress. Please wait until the process is completed.',
            'ur' => 'آپ کا اکاؤنٹ کھولنے کا عمل جاری ہے۔ برائے مہربانی عمل مکمل ہونے تک انتظار فرمائیں۔'
        ],
        'Provided CNIC is invalid' => [
            'en' => 'The CNIC provided in your record is invalid. Please verify your CNIC information.',
            'ur' => 'آپ کے ریکارڈ میں فراہم کردہ شناختی کارڈ درست نہیں ہے۔ برائے مہربانی اپنے شناختی کارڈ کی معلومات درست کروائیں۔'
        ],
        'Account cannot be opened due to minor' => [
            'en' => 'Your account cannot be opened because you are under 18 years of age. Please wait until you meet the minimum age requirement.',
            'ur' => 'آپ کی عمر 18 سال سے کم ہونے کی وجہ سے آپ کا اکاؤنٹ نہیں کھولا جا سکتا۔ برائے مہربانی مطلوبہ عمر پوری ہونے تک انتظار فرمائیں۔'
        ],
        'Invalid Address' => [
            'en' => 'Your registered address is invalid. Kindly update your correct address. please visit SWBM office for correction.',
            'ur' => 'آپ کا درج شدہ پتہ درست نہیں ہے۔ برائے مہربانی اپنا درست پتہ اپ ڈیٹ کروائیں، اور درستی کے لیے سوشل ویلفیئر (SWBM) دفتر سے رجوع کریں۔'
        ],
        'Service down. Please try again later!' => [
            'en' => 'Your account opening process is in progress. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کا عمل جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Invalid Gender' => [
            'en' => 'Your account opening request is under process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Transaction ID already exists' => [
            'en' => 'Your account opening request is already in process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پہلے سے زیرِ کارروائی ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'General Processing Error' => [
            'en' => 'Your account opening request is under process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'NO ACCOUNT FOUND' => [
            'en' => 'Your account opening request is under process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Enter ParamKey/value FatherOrHusband_Name' => [
            'en' => "Your father/husband's name is missing or incorrect in your records. Kindly update your information.",
            'ur' => 'آپ کے ریکارڈ میں والد یا شوہر کا نام درج نہیں ہے یا غلط ہے۔ برائے مہربانی اپنے کوائف درست کروائیں۔'
        ],
        'User data already exist' => [
            'en' => 'Your account opening request is already in process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پہلے سے زیرِ کارروائی ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Invalid title name' => [
            'en' => "Your account holder's title/name is missing or incorrect. Kindly verify and update your information.",
            'ur' => 'اکاؤنٹ ہولڈر کا ٹائٹل یا نام غلط یا نامکمل ہے۔ برائے مہربانی اپنے کوائف کی تصدیق اور درستی کروائیں۔'
        ],
        'Account can not be opened at this time. Please retry.' => [
            'en' => 'Your account opening request is under process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Verification Service is down' => [
            'en' => 'Your account opening request is under process. Please wait for further updates.',
            'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
        ],
        'Invalid Customer Data' => [
            'en' => 'Your CNIC is expired in the NADRA record/POL is required in BOP record',
            'ur' => 'نادرا ریکارڈ میں آپ کا شناختی کارڈ ایکسپائر ہے / بینک ریکارڈ میں ثبوتِ حیات (POL) درکار ہے۔'
        ],
    ];

    /**
     * Default remark when BOP response message does not match any predefined error.
     */
    public static $defaultRemark = [
        'en' => 'Your account opening request is under process. Please wait for further updates.',
        'ur' => 'آپ کے اکاؤنٹ کھولنے کی درخواست پر کارروائی جاری ہے۔ برائے مہربانی مزید معلومات تک انتظار فرمائیں۔'
    ];

    /**
     * Map a raw BOP response message to a user-friendly remark.
     *
     * @param string|null $message
     * @param string $format 'en' (default: exact English text), 'ur', 'bilingual', 'all'
     * @return string|array
     */
    public static function getUserFriendlyRemark($message, $format = 'en')
    {
        $raw = trim((string)$message);
        $clean = rtrim($raw, '.!');
        $lower = strtolower($clean);

        $matched = null;

        // 1. Direct case-insensitive match against predefined keys
        foreach (self::$errorMapping as $key => $data) {
            $keyClean = rtrim(strtolower(trim($key)), '.!');
            if ($lower === $keyClean) {
                $matched = $data;
                break;
            }
        }

        // 2. Intelligent pattern / substring matching if not exact match
        if (!$matched && !empty($lower)) {
            if (stripos($lower, 'mobile number already used') !== false || stripos($lower, 'already used for another cnic') !== false) {
                $matched = self::$errorMapping['Mobile number already used for another CNIC'];
            } elseif (stripos($lower, 'invalid mobile') !== false) {
                $matched = self::$errorMapping['Invalid Mobile Number'];
            } elseif (stripos($lower, 'negative list') !== false) {
                $matched = self::$errorMapping['The provided CNIC is in negative list'];
            } elseif (stripos($lower, 'new identity card') !== false) {
                $matched = self::$errorMapping['New identity card has been issued against this citizen number'];
            } elseif (stripos($lower, 'citizen number') !== false && (stripos($lower, 'not verified') !== false || stripos($lower, 'unverified') !== false)) {
                $matched = self::$errorMapping['Citizen number is not verified'];
            } elseif (stripos($lower, 'issue date') !== false) {
                $matched = self::$errorMapping['Incorrect issue date'];
            } elseif (stripos($lower, 'does not exist') !== false && stripos($lower, 'nadra') !== false) {
                $matched = self::$errorMapping['CNIC does not exist in NADRA database'];
            } elseif (stripos($lower, 'blb account') !== false) {
                $matched = self::$errorMapping['BLB account already exist with same A/C class'];
            } elseif (stripos($lower, 'invalid cnic') !== false || (stripos($lower, 'cnic') !== false && stripos($lower, 'invalid') !== false)) {
                $matched = self::$errorMapping['Provided CNIC is invalid'];
            } elseif (stripos($lower, 'minor') !== false) {
                $matched = self::$errorMapping['Account cannot be opened due to minor'];
            } elseif (stripos($lower, 'invalid address') !== false || stripos($lower, 'address') !== false) {
                $matched = self::$errorMapping['Invalid Address'];
            } elseif (stripos($lower, 'service down') !== false) {
                $matched = self::$errorMapping['Service down. Please try again later!'];
            } elseif (stripos($lower, 'invalid gender') !== false || stripos($lower, 'gender') !== false) {
                $matched = self::$errorMapping['Invalid Gender'];
            } elseif (stripos($lower, 'transaction id') !== false && stripos($lower, 'already exist') !== false) {
                $matched = self::$errorMapping['Transaction ID already exists'];
            } elseif (stripos($lower, 'general processing') !== false) {
                $matched = self::$errorMapping['General Processing Error'];
            } elseif (stripos($lower, 'no account found') !== false) {
                $matched = self::$errorMapping['NO ACCOUNT FOUND'];
            } elseif (stripos($lower, 'fatherorhusband') !== false || (stripos($lower, 'father') !== false && stripos($lower, 'name') !== false)) {
                $matched = self::$errorMapping['Enter ParamKey/value FatherOrHusband_Name'];
            } elseif (stripos($lower, 'user data already exist') !== false) {
                $matched = self::$errorMapping['User data already exist'];
            } elseif (stripos($lower, 'invalid title') !== false || stripos($lower, 'title name') !== false) {
                $matched = self::$errorMapping['Invalid title name'];
            } elseif (stripos($lower, 'account can not be opened at this time') !== false || stripos($lower, 'please retry') !== false) {
                $matched = self::$errorMapping['Account can not be opened at this time. Please retry.'];
            } elseif (stripos($lower, 'verification service is down') !== false) {
                $matched = self::$errorMapping['Verification Service is down'];
            }
        }

        // 3. Fallback to default remark
        if (!$matched) {
            $matched = self::$defaultRemark;
        }

        // Prefix to clearly distinguish BOP account opening errors from transaction errors
        $prefixEn = 'During account opening process error from BOP side: ';
        $prefixUr = 'بینک آف پنجاب کی جانب سے اکاؤنٹ اوپننگ کے عمل میں اعتراض: ';

        $enMsg = (stripos($matched['en'], 'during account opening') === false)
            ? $prefixEn . $matched['en']
            : $matched['en'];

        $urMsg = (stripos($matched['ur'], 'اکاؤنٹ اوپننگ کے عمل میں اعتراض') === false && stripos($matched['ur'], 'اکاؤنٹ کھولنے کے دوران اعتراض') === false)
            ? $prefixUr . $matched['ur']
            : $matched['ur'];

        $bilingual = $enMsg . ' / ' . $urMsg;

        switch ($format) {
            case 'ur':
                return $urMsg;
            case 'bilingual':
                return $bilingual;
            case 'all':
                return [
                    'en'        => $enMsg,
                    'ur'        => $urMsg,
                    'bilingual' => $bilingual
                ];
            case 'en':
            default:
                return $enMsg;
        }
    }

    /**
     * Eloquent Accessor for user-friendly remark
     */
    public function getUserFriendlyRemarkAttribute()
    {
        $msg = $this->responseMessage ?? $this->responsemessage ?? '';
        return self::getUserFriendlyRemark($msg, 'en');
    }
}
