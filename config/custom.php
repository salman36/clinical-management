<?php

return [
    'chat_date_format' => env('CHAT_DATE_FORMAT', 'YYYY-mm-dd'), 
    'chat_moment_date_format' => env('CHAT_MOMENT_DATE_FORMAT', 'YYYY-MM-DD'), 
    'chat_ws_url' => env('CHAT_WS_URL', ''), 
    'chat_api_secret' => env('CHAT_API_SECRET', ''),
    'ticket_types' =>[
        'complaint' => 'Complaint',
        'services' => 'services',
        'info' => 'info',
    ],
    'ticket_status' =>[
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed',
    ],
    ];