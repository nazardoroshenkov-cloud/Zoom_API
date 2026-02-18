<?php

namespace App\Telegram\Webhook\Actions;

use App\Facades\Telegram;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\Webhook;

class SelectDateService extends Webhook
{
    private $data;

    public function run()
    {
        $callbackQuery = $this->request->input('callback_query');

        if (!$callbackQuery || !isset($callbackQuery['data'])) {
            Telegram::message($this->chat_id, 'Ошибка: некорректный запрос')->send();
            return;
        }

        $this->data = json_decode($callbackQuery['data']);
        if (!$this->data || !isset($this->data->service_id)) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не выбрана')->send();
            return;
        }

        $service = Service::find($this->data->service_id);
        if (!$service) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не найдена')->send();
            return;
        }

        $text = "Вы выбрали услугу: {$service->title}\n\nОписание: {$service->description}\nЦена: {$service->price} грн.\n\nВыберите удобную дату для записи:";

        $this->generateDateButtons($this->data->service_id);

        Telegram::editButtons(
            $this->chat_id,
            $text,
            InlineButton::$buttons,
            $callbackQuery['message']['message_id']
        )->send();
    }

    private function generateDateButtons($serviceId)
    {
        $today = new \DateTime();
        $buttonsToShow = 7;

        $cacheKey = "service_data_{$this->chat_id}_{$serviceId}";
        Cache::put($cacheKey, [
            'service_id' => $serviceId,
        ], now()->addMinutes(10));

        for ($i = 0; $i < $buttonsToShow; $i++) {
            $date = clone $today;
            $date->modify("+{$i} day");
            $formattedDate = $date->format('Y-m-d');
            $dateText = $date->format('d.m (D)');
            $data = [
                'data' => $cacheKey
            ];
            InlineButton::add(
                $dateText,
                'OrderService',
                $data,
                $i + 1
            );
        }

        InlineButton::add(
            'Назад к услугам',
            'ServicesList',
            ['data' => 1],
            $buttonsToShow + 1
        );
    }
}
