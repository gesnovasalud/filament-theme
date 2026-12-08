# GesNova Salud – Filament theme

Tema para paneles de Filament 5: sidebar verde azulado (claro) y azul profundo (oscuro) GesNova y densidad compacta en desktop.

El paquete entrega **CSS fuente de Tailwind**, no CSS compilado. Cada proyecto lo importa en su propio tema de Filament y lo compila con su Vite, así sus propias clases de Tailwind siguen funcionando.

## Instalación

```bash
composer require gesnovasalud/filament-theme
```

El panel necesita un tema propio (`php artisan make:filament-theme` si aún no lo tiene). En `resources/css/filament/admin/theme.css`, importa este tema **después** del de Filament:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';
@import '../../../../vendor/gesnovasalud/filament-theme/resources/css/theme.css';

@source '../../../../app/Filament/**/*';
@source '../../../../resources/views/filament/**/*';

/* Estilos propios del proyecto */
```

Compila con `npm run build`. Después de actualizar el paquete, vuelve a compilar.

## Personalización

El color del sidebar sale de variables CSS que puedes sobrescribir en el tema del proyecto:

```css
:root {
    --gesnova-sidebar-bg: #10AAA2;
    --gesnova-sidebar-fg: #002B4F;
}

.dark {
    --gesnova-sidebar-bg: #002B4F;
}
```

Variables disponibles: `--gesnova-sidebar-bg`, `--gesnova-sidebar-fg`, `--gesnova-sidebar-fg-muted`, `--gesnova-sidebar-hover`, `--gesnova-sidebar-active-bg`, `--gesnova-sidebar-active-fg`, `--gesnova-sidebar-border`, `--gesnova-brand-fg` (color del nombre de la marca), `--gesnova-sidebar-width` (ancho del sidebar, 19rem por defecto).
