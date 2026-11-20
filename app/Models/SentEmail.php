<?php

namespace App\Models;

use App\Enums\EmailStatus;
use App\Traits\InvalidatesAdminDashboardCache;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo de registro de emails enviados por la plataforma.
 * Cada email enviado a través del EmailService se registra automáticamente
 * en esta tabla para auditoría y consulta desde el backend.
 *
 * @property int $id Identificador único
 * @property string $to Dirección email del destinatario
 * @property string|null $from Dirección email del remitente
 * @property string $subject Asunto del email
 * @property string $body Cuerpo del email (HTML)
 * @property string $mailable_class Clase PHP del Mailable utilizado
 * @property EmailStatus $status Estado: sent o failed
 * @property string|null $error_message Mensaje de error si el envío falló
 * @property array<string, mixed>|null $metadata Datos adicionales en formato JSON
 * @property Carbon|null $created_at Fecha de registro/envío
 * @property Carbon|null $updated_at Fecha de actualización
 *
 * @method static Builder<SentEmail> sent() Filtra solo emails enviados con éxito
 * @method static Builder<SentEmail> failed() Filtra solo emails que fallaron
 */
class SentEmail extends Model
{
    use HasFactory, InvalidatesAdminDashboardCache, MassPrunable;

    /** @var list<string> Campos asignables en masa */
    protected $fillable = [
        'to', 'from', 'subject', 'body', 'mailable_class',
        'status', 'error_message', 'metadata',
    ];

    /**
     * Consulta de registros elegibles para poda automática según días de retención configurados.
     *
     * @return Builder<SentEmail>
     */
    public function prunable(): Builder
    {
        $days = max(1, (int) config('mail.sent_email_retention_days', 90));

        return static::where('created_at', '<=', now()->subDays($days));
    }

    /**
     * Definición de casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => EmailStatus::class,
            'metadata' => 'array',
        ];
    }

    // =========================================================
    // SCOPES
    // =========================================================

    /**
     * Scope para filtrar solo los emails enviados exitosamente.
     *
     * @param  Builder<SentEmail>  $query
     * @return Builder<SentEmail>
     */
    public function scopeSent(Builder $query): Builder
    {
        return $query->where('status', EmailStatus::Sent);
    }

    /**
     * Scope para filtrar solo los emails que fallaron al enviarse.
     *
     * @param  Builder<SentEmail>  $query
     * @return Builder<SentEmail>
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', EmailStatus::Failed);
    }
}
