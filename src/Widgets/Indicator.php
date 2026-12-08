<?php

namespace Gesnovasalud\FilamentTheme\Widgets;

use Illuminate\Support\Number;

/**
 * Tarjeta de un indicador para IndicatorOverviewWidget, equivalente a `Stat`
 * en StatsOverviewWidget.
 */
class Indicator
{
    protected string $unit = '';

    protected int $decimals = 1;

    protected int|float|null $goal = null;

    protected int|float|null $change = null;

    protected IndicatorStatus $status = IndicatorStatus::OnTarget;

    /** @var array<int, int|float> */
    protected array $series = [];

    protected int|float|null $threshold = null;

    protected ?string $icon = null;

    protected ?string $url = null;

    protected string $urlLabel = 'Ver detalle del indicador';

    final public function __construct(protected string $label, protected int|float|null $value) {}

    public static function make(string $label, int|float|null $value): static
    {
        return new static($label, $value);
    }

    public function unit(string $unit): static
    {
        $this->unit = $unit;

        return $this;
    }

    public function decimals(int $decimals): static
    {
        $this->decimals = $decimals;

        return $this;
    }

    public function goal(int|float|null $goal): static
    {
        $this->goal = $goal;

        return $this;
    }

    /** Variación porcentual respecto de la meta o del período anterior. */
    public function change(int|float|null $change): static
    {
        $this->change = $change;

        return $this;
    }

    public function status(IndicatorStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    /** @param  array<int, int|float>  $series */
    public function series(array $series): static
    {
        $this->series = array_values($series);

        return $this;
    }

    /** Valor de la línea de umbral punteada que cruza el gráfico. */
    public function threshold(int|float|null $threshold): static
    {
        $this->threshold = $threshold;

        return $this;
    }

    public function icon(?string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function url(?string $url, ?string $label = null): static
    {
        $this->url = $url;

        if ($label !== null) {
            $this->urlLabel = $label;
        }

        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getFormattedValue(): string
    {
        return $this->format($this->value);
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function getFormattedGoal(): ?string
    {
        if ($this->goal === null) {
            return null;
        }

        $meta = Number::format($this->goal, 0, $this->decimals, locale: 'es_CL');

        return $this->unit !== '' ? "{$meta} {$this->unit}" : $meta;
    }

    public function getFormattedChange(): ?string
    {
        if ($this->change === null) {
            return null;
        }

        return ($this->change < 0 ? '−' : '+').Number::format(abs($this->change), 1, locale: 'es_CL').'%';
    }

    public function getStatus(): IndicatorStatus
    {
        return $this->status;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function getUrlLabel(): string
    {
        return $this->urlLabel;
    }

    /**
     * Geometría del gráfico (viewBox 0 0 $width $height): la serie como línea
     * y el umbral como recta horizontal. Admite cualquier cantidad de valores.
     *
     * @return array{points: string, threshold: float|null}|null
     */
    public function getChart(int $width = 300, int $height = 64, int $padding = 6): ?array
    {
        if (count($this->series) < 2) {
            return null;
        }

        $valores = $this->threshold === null ? $this->series : [...$this->series, $this->threshold];
        $minimo = min($valores);
        $rango = (max($valores) - $minimo) ?: 1;
        $alto = $height - 2 * $padding;
        $y = fn (int|float $valor): float => round($padding + $alto - (($valor - $minimo) / $rango) * $alto, 2);
        $ultimo = count($this->series) - 1;

        return [
            'points' => collect($this->series)
                ->map(fn (int|float $valor, int $indice): string => round($indice / $ultimo * $width, 2).','.$y($valor))
                ->implode(' '),
            'threshold' => $this->threshold === null ? null : $y($this->threshold),
        ];
    }

    protected function format(int|float|null $numero): string
    {
        if ($numero === null) {
            return '—';
        }

        return Number::format($numero, $this->decimals, locale: 'es_CL');
    }
}
