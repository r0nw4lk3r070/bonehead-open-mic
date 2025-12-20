<?php

return [
    'site' => [
        'title' => 'Open Mic',
        'domain' => $_ENV['DOMAIN_NAME'],
        'baseUrl' => 'https://' . $_ENV['DOMAIN_NAME'],
        'contactEmail' => 'info@' . $_ENV['DOMAIN_NAME'],
        'serverEmail' => 'noreply@' . $_ENV['DOMAIN_NAME'],
        'company' => 'Open Mic App.',
        'address' => 'Made in Leuven, Belgium',
        'logo' => '/img/mic_only.png',
        'emailLogo' => '/img/mic_only_sm.png',
    ],
];
