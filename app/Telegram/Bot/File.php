<?php

namespace App\Telegram\Bot;

use Illuminate\Support\Facades\Http;

class File extends Bot
{
    private $file;
    private $fileName;
    private $type;

    public function document(mixed $chat_id, $file, string $fileName, $reply_id = null)
    {
        $this->method = 'sendDocument';
        $this->type = 'Document';
        $this->file = $file;
        $this->fileName = $fileName;
        $this->data = [
            'chat_id' => $chat_id
        ];
        if ($reply_id) {
            $this->data['reply_parameters'] = [
                'message_id' => $reply_id,
            ];
        }
        return $this;
    }

    public function photo(mixed $chat_id, $file, string $fileName, $reply_id = null)
    {
        $this->method = 'sendDocument';
        $this->type = 'Photo';
        $this->file = $file;
        $this->fileName = $fileName;
        $this->data = [
            'chat_id' => $chat_id
        ];
        if ($reply_id) {
            $this->data['reply_parameters'] = [
                'message_id' => $reply_id,
            ];
        }
        return $this;
    }

    public function album(mixed $chat_id, array $file_url, $reply_id = null)
    {
        $this->method = 'InputMediaPhoto';
        $this->type = 'media';
        foreach ($file_url as $key => $url) {
            $this->data['media'][] = [
                'meida' => $url,
                'type' => 'photo',
            ];
        }
        $this->data['chat_id'] = $chat_id;
        if ($reply_id) {
            $this->data['reply_parameters'] = [
                'message_id' => $reply_id,
            ];
        }
        return $this;
    }

    public function send()
    {
        if ($this->file) {
            return Http::attach($this->type, $this->file, $this->fileName)->post('https://core.telegram.org/bot' . env('TELEGRAM_BOT_TOKEN') . '/' . $this->method, $this->data)->json();
        }
        return Http::post('https://core.telegram.org/bot' . env('TELEGRAM_BOT_TOKEN') . '/' . $this->method, $this->data)->json();
    }
}
