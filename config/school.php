<?php

return [

    /*
    | Require every admin to set up two-factor login (authenticator app)
    | before they can use the admin panel. Keep this true in production;
    | it can be switched off for local development only.
    */
    'admin_mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', true),

    // Payment methods are managed in the admin panel (Payments → Payment methods).

];
