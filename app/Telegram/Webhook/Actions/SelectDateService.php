<?php

namespace App\Telegram\Webhook\Actions;

use App\Models\Order;
use App\Models\Service;
use App\Facades\Telegram;
use App\Telegram\Webhook\Webhook;
use Illuminate\Support\Facades\Cache;
use App\Telegram\Helpers\InlineButton;
use Illuminate\Support\Facades\Log;

class SelectDateService extends Webhook
{
    private $data;

    public function run()
    {
        $this->data = json_decode($this->request->input('callback_query')['data'], true);
        if (!$this->data || !isset($this->data['service_id'])) {
            Log::error('Callback data is missing service_id', ['data' => $this->data]);
            return;
        }

        $service = Service::find($this->data['service_id']);
        if (!$service) {
            Log::error('Service not found', ['service_id' => $this->data['service_id']]);
            return;
        }

        $text = "Вы выбрали услугу: {$service->title}\n\nОписание: {$service->description}\nЦена: {$service->price} грн.\n\nВыберите удобную дату для записи:";

        $today = new \DateTime();
        $this->generateDateButtons($today, $service->id);

        Telegram::editButtons($this->chat_id, $text, InlineButton::$buttons, $this->request->input('callback_query')['message']['message_id'])->send();
    }

    private function generateDateButtons($today, $serviceId)
    {
        $buttonsToShow = 7;
        $cacheKey = "service_data_{$this->chat_id}_{$serviceId}";

        Cache::put($cacheKey, [
            'service_id' => $serviceId,
        ], now()->addMinutes(10));

        if ($cacheKey) {
            Log::error('Service not found', ['$cacheKey' => $cacheKey]);
        }

        for ($i = 0; $i < $buttonsToShow; $i++) {
            $date = clone $today;
            $date->modify("+{$i} day");
            $formattedDate = $date->format('Y-m-d');
            $dateText = $date->format('d.m (D)');

            $data = [
                'date' => $formattedDate
            ];

            InlineButton::add(
                $dateText,
                'OrderService',
                $data,
                $i + 1
            );
        }

        InlineButton::add('Назад к услугам', 'ServicesList', ['data' => 1], $buttonsToShow + 1);
    }
}
