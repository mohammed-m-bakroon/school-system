<?php

return [

    /*
    | Require every admin to set up two-factor login (authenticator app)
    | before they can use the admin panel. Keep this true in production;
    | it can be switched off for local development only.
    */
    'admin_mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', true),

    /*
    | How students pay for a course. A student picks one, pays outside the
    | site, then uploads the transfer reference and a receipt photo; an admin
    | approves it in the panel and the student is enrolled.
    |
    | Put your real account details in .env. A method whose details are empty
    | is hidden from students (cash is always offered).
    */
    'payment_methods' => [
        'bank_transfer' => [
            'label' => 'Bank transfer',
            'instructions' => env('PAYMENT_BANK_DETAILS'),
            'requires_reference' => true,
        ],
        'palpay' => [
            'label' => 'PalPay',
            'instructions' => env('PAYMENT_PALPAY_DETAILS'),
            'requires_reference' => true,
        ],
        'jawwal_pay' => [
            'label' => 'Jawwal Pay',
            'instructions' => env('PAYMENT_JAWWAL_PAY_DETAILS'),
            'requires_reference' => true,
        ],
        'cash' => [
            'label' => 'Cash at the school office',
            'instructions' => env('PAYMENT_CASH_DETAILS', 'Pay at the school office and keep your receipt. Upload a photo of it here.'),
            'requires_reference' => false,
        ],
    ],

];
