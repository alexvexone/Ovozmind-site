<?php

namespace App\Notifications;

use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\HttpClients\GuzzleHttpClient;

class TelegramContactNotification
{
    public function __construct(private readonly GuzzleHttpClient $httpClient) {}

    public function send(array $lead, string $locale): void
    {
        $chatId = filter_var(config('services.telegram.chat_id'), FILTER_VALIDATE_INT, ['options' => ['max_range' => -1]]);
        $threadId = filter_var(config('services.telegram.message_thread_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($chatId === false || $threadId === false) {
            throw new TelegramSDKException('Telegram contact destination is invalid.');
        }

        $lines = ["Заявка с сайта /{$locale}"];
        $labels = [
            'name' => 'Имя',
            'company' => 'Компания',
            'email' => 'Email',
            'phone' => 'Тел.',
            'scenario' => 'Сценарий',
        ];

        foreach ($labels as $field => $label) {
            $value = $lead[$field] ?? null;
            if ($value !== null) {
                $lines[] = "{$label}: {$value}";
            }
        }

        if (isset($lead['utm_source']) || isset($lead['utm_medium']) || isset($lead['utm_campaign'])) {
            $lines[] = 'UTM: '.implode(' / ', [
                $lead['utm_source'] ?? '—',
                $lead['utm_medium'] ?? '—',
                $lead['utm_campaign'] ?? '—',
            ]);
        }

        if (isset($lead['message'])) {
            $lines[] = '';
            $lines[] = $lead['message'];
        }

        $bot = new Api((string) config('services.telegram.bot_token'), httpClientHandler: $this->httpClient);
        $bot->setConnectTimeOut(3)->setTimeOut(8);
        $message = $bot->sendMessage([
            'chat_id' => $chatId,
            'message_thread_id' => $threadId,
            'text' => implode("\n", $lines),
            'link_preview_options' => '{"is_disabled":true}',
        ]);

        if (! is_int($message->get('message_id'))) {
            throw new TelegramSDKException('Telegram returned no message ID.');
        }
    }
}
