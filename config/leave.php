<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Leave Type Definitions
    |--------------------------------------------------------------------------
    |
    | Each leave type is stored in the database using the array key while the
    | displayed label is defined inside the array. Optionally, a leave type can
    | specify which counter column on the employees table should be incremented
    | once the request is approved.
    |
    */

    'types' => [
        'Casual Leave' => [
            'label' => 'Щорічна відпустка',
            'track_column' => 'casual_leave',
        ],
        'Sick Leave' => [
            'label' => 'Лікарняна',
            'track_column' => 'sick_leave',
        ],
        'Emergency Leave' => [
            'label' => 'Надзвичайна відпустка',
            'track_column' => 'emergency_leave',
        ],
        'Study Leave' => [
            'label' => 'Навчальна відпустка',
        ],
        'Unpaid Leave' => [
            'label' => 'Відпустка без збереження заробітної плати',
        ],
        'Other' => [
            'label' => 'Інша причина',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Leave Limits
    |--------------------------------------------------------------------------
    |
    | The maximum number of leave days an employee can consume (approved or
    | pending) within the tracked period. Adjust to match your policy.
    |
    */

    'max_total_days' => env('LEAVE_MAX_TOTAL_DAYS', 56),
];
