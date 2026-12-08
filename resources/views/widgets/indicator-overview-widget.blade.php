@php
    use Filament\Support\View\ComponentAttributeBag;

    use function Filament\Support\get_color_css_variables;

    $columns = $this->getColumns();
    $heading = $this->getHeading();
    $description = $this->getDescription();
@endphp

<x-filament-widgets::widget class="fi-wi-indicator-overview">
    @if (filled($heading) || filled($description))
        <div class="mb-4">
            @if (filled($heading))
                <h3 class="text-base font-semibold text-gray-950 dark:text-white">{{ $heading }}</h3>
            @endif

            @if (filled($description))
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div {{ (new ComponentAttributeBag)->grid($columns)->class(['gap-4']) }}>
        @foreach ($this->getIndicators() as $indicator)
            @php
                $status = $indicator->getStatus();
                $color = $status->getColor();
                $chart = $indicator->getChart();
            @endphp

            <x-filament::section
                compact
                class="border-t-4 border-t-(--color-700) dark:border-t-(--color-400)"
                @style([get_color_css_variables($color, [400, 500, 600, 700])])
            >
                <div class="flex items-center gap-3">
                    @if ($indicator->getIcon())
                        <x-filament::icon
                            :icon="$indicator->getIcon()"
                            class="size-6 text-(--color-700) dark:text-(--color-400)"
                        />
                    @endif

                    <span class="text-sm font-semibold text-gray-950 dark:text-white">
                        {{ $indicator->getLabel() }}
                    </span>
                </div>

                <div class="mt-3 flex items-baseline justify-between gap-2">
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-bold text-(--color-700) dark:text-(--color-400)">
                            {{ $indicator->getFormattedValue() }}
                        </span>

                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $indicator->getUnit() }}</span>
                    </div>

                    @if ($indicator->getFormattedChange())
                        <span class="text-sm font-medium text-(--color-700) dark:text-(--color-400)">
                            {{ $indicator->getFormattedChange() }}
                        </span>
                    @endif
                </div>

                <div class="mt-1 flex items-center justify-between gap-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">
                        @if ($indicator->getFormattedGoal())
                            Meta: <span class="font-semibold text-gray-950 dark:text-white">{{ $indicator->getFormattedGoal() }}</span>
                        @endif
                    </span>

                    <x-filament::badge :color="$color" :icon="$status->getIcon()">
                        {{ $status->getLabel() }}
                    </x-filament::badge>
                </div>

                @if ($chart)
                    <svg
                        viewBox="0 0 300 64"
                        preserveAspectRatio="none"
                        class="mt-3 h-16 w-full overflow-visible text-(--color-700) dark:text-(--color-400)"
                        role="img"
                        aria-label="Tendencia de {{ $indicator->getLabel() }}"
                    >
                        @if ($chart['threshold'] !== null)
                            <line
                                x1="0"
                                x2="300"
                                y1="{{ $chart['threshold'] }}"
                                y2="{{ $chart['threshold'] }}"
                                stroke="currentColor"
                                stroke-opacity="0.45"
                                stroke-width="1.5"
                                stroke-dasharray="4 4"
                                vector-effect="non-scaling-stroke"
                            />
                        @endif

                        <polyline
                            points="{{ $chart['points'] }}"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linejoin="round"
                            stroke-linecap="round"
                            vector-effect="non-scaling-stroke"
                        />
                    </svg>
                @endif

                @if ($indicator->getUrl())
                    <div class="mt-3 border-t border-gray-200 pt-3 dark:border-white/10">
                        <x-filament::link :href="$indicator->getUrl()" size="sm">
                            {{ $indicator->getUrlLabel() }}
                        </x-filament::link>
                    </div>
                @endif
            </x-filament::section>
        @endforeach
    </div>
</x-filament-widgets::widget>
