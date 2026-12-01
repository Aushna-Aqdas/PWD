<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'messagepitb'=> [
  'securityKey2'   => env('PITBSECURITYKEY2'),
        'securityKey'   => env('PITBSECURITYKEY'),
        'url'    => env('PITB_MESSAGE_URL'),
    ],
    'pspa'=> [

        'securityKey'   => env('PSPASECURITYKEY'),
        'url'    => env('PSPA_URL'),
    ],

    'bisp'=> [
         'password' => env('API_PASSWORD'),
        'username'   => env('API_USERNAME'),
        'url'    => env('API_BASE_URL'),
    ],

     // BISP NDEP PMT API (new)
    // BISP_NDEP_MOCK=true  → dummy PMT + bisp_pmt_logs (no live API)
    // BISP_NDEP_MOCK=false → real GetPMT API hit + logs
    'bisp_ndep' => [
        'url' => env('BISP_NDEP_URL', 'https://ndep-apig.bisp.gov.pk'),
        'username' => env('BISP_NDEP_USERNAME', 'pitb'),
        'password' => env('BISP_NDEP_PASSWORD', 'pitb!@#$%^&*()'),
        'mock' => filter_var(env('BISP_NDEP_MOCK', false), FILTER_VALIDATE_BOOLEAN),
        // force one scenario for all CNICs when mock=true: zero|lt45|gt45|random|error|not_found
        'mock_scenario' => env('BISP_NDEP_MOCK_SCENARIO', null),
    ],
    
    'dastak'=> [
         'DASTAK_STAGING_KEY' => env('DASTAK_STAGING_KEY'),
         'DASTAK_STAGING_URL'   => env('DASTAK_STAGING_URL'),
        'DASTAK_STAGING_APP_KEY'    => env('DASTAK_STAGING_APP_KEY'),
        'DASTAK_LIVE_URL'   => env('DASTAK_LIVE_URL'),
        'DASTAK_LIVE_KEY'    => env('DASTAK_LIVE_KEY'),
         'DASTAK_LIVE_APP_KEY'    => env('DASTAK_LIVE_APP_KEY'),
    ],
    'adwc' => [
        'api_url' => env('ADWC_API_URL', 'https://mkbapi.punjab.gov.pk/api/MaryumKoBtao/ADWCStatus'),
        'app_version' => env('ADWC_APP_VERSION', '1.6.0'),
        'system_name' => env('ADWC_SYSTEM_NAME', 'CM1000-ADWC'),
        'username' => env('ADWC_USERNAME', 'WCMNd7dOT6'),
        'password' => env('ADWC_PASSWORD', 'UYGzxoKRu9'),
        // MKB (source mkb_adwc) still fetches PMT, but is not blocked through this date (Asia/Karachi).
        'mkb_pmt_restriction_until' => env('ADWC_MKB_PMT_RESTRICTION_UNTIL', '2026-11-01'),
    ],

    // HCBOP schedule top-up BOP bank API
    // mock=true → local dashboard: NO real Token/Inquiry/TopUp; hardcoded Success + DB save
    // Live server: HCBOP_BOP_MOCK=false
    'hcbop_bop' => [
        'mock' => filter_var(
            env('HCBOP_BOP_MOCK', env('APP_ENV', 'local') !== 'production'),
            FILTER_VALIDATE_BOOLEAN
        ),
        // local/mock pe UI Start + log refresh khud runner chala de (cron ki zaroorat nahi)
        'drive_from_ui' => filter_var(
            env('HCBOP_TOPUP_DRIVE_FROM_UI', env('APP_ENV', 'local') !== 'production'),
            FILTER_VALIDATE_BOOLEAN
        ),
        'base_url' => env('HCBOP_BOP_BASE_URL', 'http://172.16.112.109:10002'),
        'token_body' => env(
            'HCBOP_BOP_TOKEN_BODY',
            'grant_type=password&Username=VTBOYVR3PT0%3D&Password=G%2Fqbm8QCGpok9oNcjTjtAXfn5yzEe43EFo6qAhMkeqU%3D'
        ),
    ],

    'mkb_crm' => [
        'status_url' => env('APP_ENV') === 'staging'
            ? 'https://dev-net.pitb.gov.pk:451/rest/api/MaryumKoBtao/MarriageGrantStatus?api-version=1'
            : env('MKB_CRM_STATUS_URL', 'https://crm.punjab.gov.pk/rest/api/MaryumKoBtao/MarriageGrantStatus?api-version=1'),
        'username' => env('MKB_STATUS_USERNAME'),
        'password' => env('MKB_STATUS_PASSWORD'),
        'app_version' => env('MKB_CRM_APP_VERSION', '1.3.0'),
        'system_name' => env('MKB_CRM_SYSTEM_NAME', 'CM1000-ADWC'),
        'timeout' => 8,
        'concurrency' => 5,
        'abort_after_timeouts' => 3,
    ],
];
