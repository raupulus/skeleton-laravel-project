<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\EmailStatus;
use App\Jobs\SendTrackedEmailJob;
use App\Models\SentEmail;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

/**
 * Servicio centralizado para el envío de emails de la plataforma.
 * Todos los emails enviados a través de este servicio se registran automáticamente
 * en la tabla sent_emails para auditoría y consulta desde el backend.
 */
class EmailService
{
    /**
     * Envía un email y lo registra en la tabla sent_emails.
     * Si el envío falla, registra el error con status=failed y reporta la excepción.
     */
    public function send(Mailable $mailable, string $to, string $subject): SentEmail
    {
        $fromAddress = Str::limit((string) (config('mail.from.address') ?: 'noreply@example.com'), 512, '');
        $safeTo = Str::limit($to, 512, '');
        $safeSubject = Str::limit($subject, 512, '');
        $mailableClass = Str::limit(get_class($mailable), 255, '');

        try {
            $body = $mailable->render();
        } catch (Throwable $e) {
            report($e);

            return SentEmail::create([
                'to' => $safeTo,
                'from' => $fromAddress,
                'subject' => $safeSubject,
                'body' => '',
                'mailable_class' => $mailableClass,
                'status' => EmailStatus::Failed,
                'error_message' => $e->getMessage(),
            ]);
        }

        try {
            Mail::to($to)->send($mailable);

            return SentEmail::create([
                'to' => $safeTo,
                'from' => $fromAddress,
                'subject' => $safeSubject,
                'body' => $body,
                'mailable_class' => $mailableClass,
                'status' => EmailStatus::Sent,
            ]);
        } catch (Throwable $e) {
            report($e);

            return SentEmail::create([
                'to' => $safeTo,
                'from' => $fromAddress,
                'subject' => $safeSubject,
                'body' => $body,
                'mailable_class' => $mailableClass,
                'status' => EmailStatus::Failed,
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Encola el envío auditado del email mediante SendTrackedEmailJob con reintentos progresivos.
     */
    public function queue(Mailable $mailable, string $to, string $subject): void
    {
        SendTrackedEmailJob::dispatch($mailable, $to, $subject);
    }
}
