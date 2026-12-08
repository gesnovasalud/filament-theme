<?php

namespace Gesnovasalud\FilamentTheme\Widgets;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

/**
 * Estado de un indicador frente a su meta. Los valores del enum se pueden guardar en base de datos o recibir desde una API.
 */
enum IndicatorStatus: string implements HasColor, HasIcon, HasLabel
{
    case OnTarget = 'ok';
    case Warning = 'alerta';
    case Critical = 'critico';
    case NoGoal = 'sin_meta';
    case NoData = 'sin_dato';

    public function getLabel(): string
    {
        return match ($this) {
            self::OnTarget => 'En meta',
            self::Warning => 'Alerta',
            self::Critical => 'Crítico',
            self::NoGoal => 'Sin meta',
            self::NoData => 'Sin dato',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::OnTarget => 'success',
            self::Warning => 'warning',
            self::Critical => 'danger',
            self::NoGoal => 'gray',
            self::NoData => 'gray',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::OnTarget => 'heroicon-o-check-circle',
            self::Warning => 'heroicon-o-exclamation-triangle',
            self::Critical => 'heroicon-o-x-circle',
            self::NoGoal => 'heroicon-o-minus-circle',
            self::NoData => 'heroicon-o-minus-circle',
        };
    }
}
