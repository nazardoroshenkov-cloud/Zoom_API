<?php

namespace App\Telegram\Webhook\Actions;

use App\Facades\Telegram;
use App\Models\Service;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\UserState;
use App\Telegram\Webhook\Webhook;
use Illuminate\Http\Request;

class BeforeOrderService extends Webhook
{
    private $data;

    public function run()
    {
        $this->data = json_decode($this->request->input('callback_query')['data']);

        if (!isset($this->data)) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не найдена')->send();
            return;
        }

        $service = Service::find($this->data);

        if (!$service) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не существует')->send();
            return;
        }

        // Order::create([
        //     'telegram_user_id' => $this->chat_id,
        //     'service' => $service->id,
        // ]);

        $text = (string)view('telegram.afterOrder', ['service' => $service]);
        Telegram::editMessage($this->chat_id, $text, $this->request->input('callback_query')['message']['message_id'])->send();
    }
}
