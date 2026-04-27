<?php

namespace App\Support;

class Validator
{
    public static function validateBooking($data)
    {
        if (!is_array($data)) {
            return 'Invalid JSON';
        }

        if (!isset($data['name']) || empty($data['name'])) {
            return 'Name is required';
        }

        if (!isset($data['event_id'])) {
            return 'Event ID is required';
        }

        return null;
    }
}