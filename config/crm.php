<?php

return [

    /*
     * Token for POST /api/leads. Website forms send it as "Authorization: Bearer <token>".
     * The endpoint is switched off while the token is empty.
     */
    'lead_token' => env('CRM_LEAD_TOKEN'),

    /*
     * Demo mode: the login page offers one-click sign-in as the seeded head of sales or manager,
     * team management is read-only and the data is re-seeded every night.
     */
    'demo' => (bool) env('CRM_DEMO', false),

];
