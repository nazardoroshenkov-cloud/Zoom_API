<?php

namespace App\Telegram\Webhook;

class UserState
{
    protected $storage = [];

    public function setNextAction($chat_id, $action)
    {
        $this->storage[$chat_id] = $action;
    }

    public function getNextAction($chat_id)
    {
        return $this->storage[$chat_id] ?? null;
    }

    public function clearState($chat_id)
    {
        unset($this->storage[$chat_id]);
    }
}
