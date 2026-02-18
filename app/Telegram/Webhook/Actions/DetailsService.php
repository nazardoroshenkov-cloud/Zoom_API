<?php

namespace App\Telegram\Webhook\Actions;

use App\Facades\Telegram;
use App\Models\Service;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\Webhook;

class DetailsService extends Webhook
{
    private $data;

    public function run()
    {
        $this->data = json_decode($this->request->input('callback_query')['data']);

        $service = Service::find($this->data->service_id);

        $data = [
            'service_id' => $this->data->service_id,
        ];

        InlineButton::add('Заказать услугу', 'SelectDateService', $data, 1);
        InlineButton::add('Вернутся обратно', 'ServicesList', ['data' => 1], 2);
        $text = (string)view('telegram.service', ['service' => $service]);

        Telegram::editButtons($this->chat_id, $text, InlineButton::$buttons, $this->request->input('callback_query')['message']['message_id'])->send();
    }
}
