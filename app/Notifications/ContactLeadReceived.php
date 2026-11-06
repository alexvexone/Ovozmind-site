<?php

namespace App\Notifications;

use App\Models\ContactLead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactLeadReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $leadId)
    {
        $this->onConnection(config('marketing.leads.queue_connection'))->onQueue('leads')->afterCommit();
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $lead = ContactLead::findOrFail($this->leadId);

        return (new MailMessage)->subject('Новая заявка Ovozmind AI #'.$lead->id)
            ->greeting('Новая заявка с сайта')
            ->line('Имя: '.$lead->name)->line('Компания: '.$lead->company)
            ->line('Email: '.($lead->email ?: 'не указан'))->line('Телефон: '.($lead->phone ?: 'не указан'))
            ->line('Сценарий: '.($lead->scenario ?: 'не указан'))
            ->line('Комментарий: '.($lead->message ?: 'не указан'))
            ->line('Страница: '.$lead->source_page);
    }

    public function failed(Throwable $exception): void
    {
        ContactLead::whereKey($this->leadId)->update(['notification_status' => 'failed']);
        Log::error('Lead notification delivery failed.', ['lead_id' => $this->leadId]);
    }
}
