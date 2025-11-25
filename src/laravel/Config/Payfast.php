<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Testing Mode
    |--------------------------------------------------------------------------
    |
    | Enable testing mode to use sandbox/test endpoints
    |
    */
    'testing_mode' => env('PAYFAST_TESTING_MODE', true),

    /*
    |--------------------------------------------------------------------------
    | Merchant ID
    |--------------------------------------------------------------------------
    |
    | Your merchant ID provided by Payfast
    |
    */
    'merchant_id' => env('PAYFAST_MERCHANT_ID'),

    /*
    |--------------------------------------------------------------------------
    | Merchant Key
    |--------------------------------------------------------------------------
    |
    | Your merchant key provided by Payfast
    |
    */
    'merchant_key' => env('PAYFAST_MERCHANT_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Passphrase
    |--------------------------------------------------------------------------
    |
    | Security passphrase set by you on Payfast
    |
    */
    'passphrase' => env('PAYFAST_PASSPHRASE'),
];
