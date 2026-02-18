<?php

namespace App\Telegram\Webhook\Commands;

use App\Facades\Telegram;
use App\Telegram\Webhook\Webhook;

class EditProfile extends Webhook
{
    public function run() {
        return Telegram::message(env('TELEGRAM_CHAT_ID'), 'Редактирую профиль')->send();
    }
}
