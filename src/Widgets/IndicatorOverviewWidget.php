<?php

namespace Gesnovasalud\FilamentTheme\Widgets;

use Filament\Widgets\Widget;

/**
 * Widget base para mostrar tarjetas de indicadores, equivalente a
 * StatsOverviewWidget. Se extiende y se devuelven los indicadores:
 *
 *     class IndicadoresQuirurgicosWidget extends IndicatorOverviewWidget
 *     {
 *         protected function getIndicators(): array
 *         {
 *             return [
 *                 Indicator::make('Tasa de ocupación diaria', 76.5)
 *                     ->unit('%')->goal(85)->change(-17.9)
 *                     ->status(IndicatorStatus::Warning)
 *                     ->series([...])->threshold(85),
 *             ];
 *         }
 *     }
 */
abstract class IndicatorOverviewWidget extends Widget
{
    protected string $view = 'filament-theme::widgets.indicator-overview-widget';

    protected int|string|array $columnSpan = 'full';

    /** @var int|array<string, int>|null */
    protected int|array|null $columns = null;

    protected ?string $heading = null;

    protected ?string $description = null;

    /**
     * @return array<int, Indicator>
     */
    abstract protected function getIndicators(): array;

    /**
     * @return int|array<string, int>
     */
    protected function getColumns(): int|array
    {
        return $this->columns ?? ['default' => 1, 'md' => 3, 'xl' => 5];
    }

    protected function getHeading(): ?string
    {
        return $this->heading;
    }

    protected function getDescription(): ?string
    {
        return $this->description;
    }
}
