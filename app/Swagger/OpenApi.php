<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\OpenApi(
 *   @OA\Info(
 *     title="Booking / Reservation API",
 *     version="1.0.0",
 *     description="API for hotels, cars and services booking"
 *   ),
 *   @OA\Server(
 *     url="http://localhost/api",
 *     description="Local API server"
 *   )
 * )
 */
class OpenApi
{
}
