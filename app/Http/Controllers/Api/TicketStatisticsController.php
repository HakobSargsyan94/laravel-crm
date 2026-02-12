<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TicketStatisticsService;
use Illuminate\Http\JsonResponse;

class TicketStatisticsController extends Controller
{
    public function index(TicketStatisticsService $service): JsonResponse
    {
        return response()->json($service->getStatistics());
    }
}
