<?php

namespace App\Controllers;

use App\Helpers\Response;
use App\Support\Validator;

class EventController
{
    public function index()
    {
        $events = require __DIR__ . '/../Data/events.php';
        Response::json($events, 200);
    }

    public function book()
    {
        // Check Content-Type
        if (!isset($_SERVER['CONTENT_TYPE']) || $_SERVER['CONTENT_TYPE'] !== 'application/json') {
            Response::json(['error' => 'Unsupported Media Type'], 415);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $error = Validator::validateBooking($data);
        if ($error) {
            Response::json(['error' => $error], 422);
        }

        $events = require __DIR__ . '/../Data/events.php';

        foreach ($events as &$event) {
            if ($event['id'] == $data['event_id']) {

                if ($event['slots'] <= 0) {
                    Response::json(['error' => 'Event is full'], 422);
                }

                $event['slots']--;

                Response::json([
                    'message' => 'Booking successful',
                    'event' => $event
                ], 201);
            }
        }

        Response::json(['error' => 'Event not found'], 404);
    }
}