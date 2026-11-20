<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Mailable;

/**
 * Job en cola para enviar emails de forma asíncrona con reintentos progresivos
 * y registro automático en la tabla sent_emails vía EmailService.
 */
class SendTrackedEmailJob implements ShouldQueue
{
    use Queueable;

    /** Número máximo de intentos antes de mover a failed_jobs. */
    public int $tries = 3;

    /** Tiempo máximo de ejecución del job en segundos. */
    public int $timeout = 30;

    /**
     * Segundos de espera entre reintentos consecutivos.
     *
     * @var array<int, int>
     */
    public array $backoff = [10, 60, 300];

    public function __construct(
        public readonly Mailable $mailable,
        public readonly string $to,
        public readonly string $subject,
    ) {}

    /**
     * Ejecuta el envío síncrono auditado del correo a través del EmailService.
     */
    public function handle(EmailService $emailService): void
    {
        $emailService->send($this->mailable, $this->to, $this->subject);
    }
}
