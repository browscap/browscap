<?php

declare(strict_types=1);

return [
    'issue-3250-A' => [
        'ua' => 'Mozilla/5.0 (Linux; Android 14) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.7204.179 Mobile Safari/537.36 JeevesBrowser/1.47',
        'properties' => [
            'Browser' => 'Jeeves Browser',
            'Browser_Maker' => 'Jeeves Browser',
            'Version' => '1.47',
            'Comment' => 'Jeeves Browser 1.47',
            'Platform' => 'Android',
        ],
        'lite' => false,
        'standard' => true,
        'full' => true,
    ],
    'issue-3250-B' => [
        'ua' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.7204.179 Safari/537.36 JeevesBrowser/1.47',
        'properties' => [
            'Browser' => 'Jeeves Browser',
            'Browser_Maker' => 'Jeeves Browser',
            'Version' => '1.47',
            'Comment' => 'Jeeves Browser 1.47',
            'Platform' => 'Linux',
        ],
        'lite' => false,
        'standard' => true,
        'full' => true,
    ],
];
