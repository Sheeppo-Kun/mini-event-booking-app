<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\EventController;
use App\Helpers\Response;


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];


$controller = new EventController();

if ($uri === '/') {

   
    $events = require __DIR__ . '/../src/Data/events.php';

    // view
    require __DIR__ . '/../views/home.php';
    exit;
}

// GET /events
if ($uri === '/events') {

    if ($method !== 'GET') {
        Response::json(['error' => 'Method Not Allowed'], 405);
    }

    $controller->index();
}


// POST /book
if ($uri === '/book') {

    if ($method !== 'POST') {
        Response::json(['error' => 'Method Not Allowed'], 405);
    }

    $controller->book();
}

//404
Response::json(['error' => 'Not Found'], 404);