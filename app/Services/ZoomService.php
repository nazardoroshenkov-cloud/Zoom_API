<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\ZoomMeetingInvitation;

class ZoomService
{
    public function generateToken(): string
    {
        $cachedToken = cache()->get('zoom_access_token');
        if ($cachedToken) {
            return $cachedToken;
        }

        try {
            $base64String = base64_encode(env('ZOOM_CLIENT_ID') . ':' . env('ZOOM_CLIENT_SECRET'));
            $accountId = env('ZOOM_ACCOUNT_ID');

            $responseToken = Http::withHeaders([
                "Content-Type" => "application/x-www-form-urlencoded",
                "Authorization" => "Basic {$base64String}"
            ])->post("https://zoom.us/oauth/token?grant_type=account_credentials&account_id={$accountId}");

            $accessToken = $responseToken->json()['access_token'];

            cache()->put('zoom_access_token', $accessToken, now()->addHour());

            return $accessToken;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createMeeting(array $meetingData, $userEmail): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateToken(),
                'Content-Type' => 'application/json',
            ])->post("https://api.zoom.us/v2/users/me/meetings", [
                'topic' => $meetingData['title'],
                'type' => 2,
                'start_time' => Carbon::parse($meetingData['start_time'])->toIso8601String(),
                'duration' => $meetingData['duration'],
            ]);

            $meeting = $response->json();

            $this->sendEmailInvitation($userEmail, $meeting);

            return $meeting;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function sendEmailInvitation($userEmail, $meeting)
    {
        Mail::to($userEmail)->send(new ZoomMeetingInvitation($meeting));
    }
}
