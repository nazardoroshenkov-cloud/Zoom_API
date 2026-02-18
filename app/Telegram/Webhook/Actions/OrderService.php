<?php

namespace App\Telegram\Webhook\Actions;

use App\Facades\Telegram;
use App\Models\Service;
use App\Telegram\Helpers\InlineButton;
use App\Telegram\Webhook\Webhook;
use Illuminate\Support\Facades\Cache;

class OrderService extends Webhook
{
    private $data;

    public function run()
    {
        $callbackQuery = $this->request->input('callback_query');

        if (!$callbackQuery) {
            Telegram::message($this->chat_id, 'Ошибка: некорректный запрос')->send();
            return;
        }

        $this->data = json_decode($callbackQuery['data'] ?? '{}');

        $cacheKey = $this->data->cache_key ?? null;
        if (!$cacheKey || !Cache::has($cacheKey)) {
            Telegram::message($this->chat_id, 'Ошибка: данные не найдены. Повторите выбор услуги.')->send();
            return;
        }

        $cachedData = Cache::get($cacheKey);

        Cache::forget($cacheKey);

        // Проверяем наличие service_id
        $serviceId = $cachedData['service_id'] ?? null;
        if (!$serviceId) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не найдена')->send();
            return;
        }

        // Извлекаем модель Service
        $service = Service::find($serviceId);
        if (!$service) {
            Telegram::message($this->chat_id, 'Ошибка: услуга не существует')->send();
            return;
        }

        // Формируем текст ответа
        $text = (string)view('telegram.afterOrder', ['service' => $service]);

        // Добавляем кнопку для возврата к списку услуг
        InlineButton::add('Вернуться к списку услуг', 'ServicesList', ['data' => 1], 1);

        // Отправляем обновлённое сообщение с кнопками
        Telegram::editButtons($this->chat_id, $text, InlineButton::$buttons, $callbackQuery['message']['message_id'])->send();
    }
}
