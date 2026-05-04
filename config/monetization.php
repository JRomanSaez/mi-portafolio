<?php

return [
    'projects' => [
        'default_limit' => (int) env('PROJECTS_DEFAULT_LIMIT', 3),
    ],

    'fake_payments' => [
        'currency' => env('FAKE_PAYMENTS_CURRENCY', 'EUR'),
        'project_slot_packs' => [
            'projects_5' => [
                'name' => 'Pack +5 proyectos',
                'project_slots' => 5,
                'amount_cents' => 900,
            ],
            'projects_10' => [
                'name' => 'Pack +10 proyectos',
                'project_slots' => 10,
                'amount_cents' => 1500,
            ],
            'projects_25' => [
                'name' => 'Pack +25 proyectos',
                'project_slots' => 25,
                'amount_cents' => 2900,
            ],
        ],
    ],
];
