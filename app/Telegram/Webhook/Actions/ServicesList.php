<?php

namespace App\Telegram\Webhook\Actions;

use App\Facades\Telegram;
use App\Models\Service;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\Webhook;

class ServicesList extends Webhook
{
    private $data;

    public function run()
    {
        $this->data = json_decode($this->request->input('callback_query')['data']);

        if (!isset($this->data->button_number)) {
            Telegram::message($this->chat_id, 'Ошибка: действие не найдено')->send();
            return;
        }

        $services = Service::all();

        if ($services->isEmpty()) {
            Telegram::message($this->chat_id, 'Услуги пока недоступны')->send();
            return;
        }

        foreach ($services as $service) {
            $data = [
                'service_id' => $service->id,
            ];
            InlineButton::add(
                $service->title,
                'DetailsService',
                $data,
                $service->id,
            );
        }
        Telegram::editButtons($this->chat_id, 'Выберите услугу:', InlineButton::$buttons, $this->request->input('callback_query')['message']['message_id'])->send();
    }
}
