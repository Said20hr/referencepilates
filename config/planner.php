<?php

return [
    // Members plan in French time; the app itself runs in UTC.
    'timezone' => env('PLANNER_TIMEZONE', 'Europe/Paris'),

    // Time of the "today in your programme" email (site time zone).
    'morning_at' => env('PLANNER_MORNING_AT', '08:00'),

    // Default reminder before a planned session, in minutes (members can change it).
    'default_reminder' => (int) env('PLANNER_DEFAULT_REMINDER', 30),
];
