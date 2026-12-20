<?php
/**
 * Custom API for This or That service
 *
 * @author      Anton Lukin <anton@lukin.me>
 * @license     MIT License
 * @since       2.0
 */

/**
 * Register composer auto loader
 */
require_once(__DIR__ . '/../vendor/autoload.php');


/**
 * Set root path variable
 */
Flight::set('config.root_path', __DIR__);


/**
 * Log errors to the web server's error log file
 */
Flight::set('flight.log_errors', true);


/**
 * Autoload classes
 */
Flight::path(__DIR__ . '/classes/');


/**
 * Send JSON response and stop the script
 *
 * Flight 3 only buffers the body in Flight::json() and sends it at the end of Flight::start(),
 * so the response has to be sent before exit. Flight::jsonHalt() would do this too, but it drops
 * the charset from Content-Type and stops escaping slashes, so keep the format API clients get now.
 */
Flight::map('sendJson', function (array $message, int $code = 200) {
    Flight::response()
        ->clearBody()
        ->status($code)
        ->header('Content-Type', 'application/json; charset=utf-8')
        ->write(json_encode($message, JSON_UNESCAPED_UNICODE))
        ->send();

    exit;
});


/**
 * Remap default errors
 */
Flight::map('error', function (Throwable $exception) {
    $message = ['ok' => false, 'description' => 'Ошибка сервера'];

    Flight::sendJson($message, 500);
});

Flight::map('notFound', function () {
    $message = ['ok' => false, 'description' => 'Метод не найден'];

    Flight::sendJson($message, 404);
});


/**
 * Flight 3 answers a known URL with a wrong HTTP method (e.g. PUT /register) with 405.
 * Keep the same 404 JSON response as for unknown methods.
 */
Flight::map('methodNotFound', function () {
    Flight::notFound();
});


/**
 * Flight 3 also routes HEAD and OPTIONS requests to GET routes.
 * The API accepts only GET and POST, so answer them with the same 404 as before.
 */
Flight::before('start', function () {
    if (in_array(Flight::request()->method, ['HEAD', 'OPTIONS'], true)) {
        Flight::notFound();
    }
});


/**
 * We are ready to handle requests
 */
require_once(__DIR__ . '/routes.php');


/**
 * Start application with Flight
 *
 * @link https://docs.flightphp.com/
 */
Flight::start();
