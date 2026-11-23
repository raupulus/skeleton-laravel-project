<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Utilidad centralizada para validar URLs de YouTube y generar URLs seguras de inserción
 * (`youtube-nocookie.com/embed/{id}`) sin exponer iframes a dominios arbitrarios.
 */
final class YouTubeUrl
{
    /**
     * Expresión regular estricta para URLs estándar de YouTube (watch, youtu.be, embed, shorts).
     */
    public const VALIDATION_REGEX = '#^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/|youtube-nocookie\.com/embed/)([A-Za-z0-9_-]{6,20})(?:[?&][^\s]*)?$#i';

    /**
     * Extrae el identificador de vídeo de una URL válida de YouTube o devuelve null.
     */
    public static function extractVideoId(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        if (preg_match(self::VALIDATION_REGEX, trim($url), $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    /**
     * Devuelve la URL segura de inserción con privacidad mejorada (`youtube-nocookie.com`).
     */
    public static function toEmbedUrl(?string $url): ?string
    {
        $videoId = self::extractVideoId($url);

        return $videoId !== null ? 'https://www.youtube-nocookie.com/embed/'.$videoId : null;
    }
}
