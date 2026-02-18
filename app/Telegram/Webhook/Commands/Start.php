<?php

namespace App\Telegram\Webhook\Commands;

use App\Facades\Telegram;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\Webhook;

class Start extends Webhook
{
    public function run() {
        InlineButton::add('Список услуг', 'ServicesList', ['data' => 1], 1);
        InlineButton::link('Вернутся на сайт', 'https://f831-87-244-173-252.ngrok-free.app', 2);

        Telegram::buttons(env('TELEGRAM_CHAT_ID'), 'Выберите действие:', InlineButton::$buttons)->send();
    }
}
