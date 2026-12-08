<?php

namespace Gesnovasalud\FilamentTheme;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentThemeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-theme';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews(static::$name);
    }
}
