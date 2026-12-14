<?php

return [
    'categories' => ['requests', 'borrowings', 'maintenances', 'intangible'],
    'preferences_defaults' => [
        'requests' => true,
        'borrowings' => true,
        'maintenances' => true,
        'intangible' => true,
    ],
    'verification_expiration_minutes' => 60,
    'queue_recovery' => [
        'stale_after_minutes' => 5,
        'max_enqueue_attempts' => 3,
        'batch_size' => 100,
    ],
];
