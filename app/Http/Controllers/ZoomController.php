<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Services\ZoomService;

class ZoomController extends Controller
{
    protected $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        $this->zoomService = $zoomService;
    }

    public function createMeeting(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'start_time' => 'required|date',
            'duration' => 'required|numeric'
        ]);

        $userEmail = $request->input('email');

        return $this->zoomService->createMeeting($validated, $userEmail);

        return $response->json();
    }
}
