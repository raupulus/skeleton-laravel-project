<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Enum que define los tipos de dato soportados para configuraciones del sistema.
 */
enum SettingType: string implements HasLabel
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Image = 'image';
    case Number = 'number';
    case Boolean = 'boolean';
    case Json = 'json';

    /**
     * Devuelve la etiqueta legible y traducida del tipo de configuración.
     */
    public function label(): string
    {
        return match ($this) {
            self::Text => __('filament.type_text'),
            self::Textarea => __('filament.type_textarea'),
            self::Image => __('filament.type_image'),
            self::Number => __('filament.type_number'),
            self::Boolean => __('filament.type_boolean'),
            self::Json => __('filament.type_json'),
        };
    }

    public function getLabel(): string
    {
        return $this->label();
    }
}
