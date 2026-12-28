<?php

declare(strict_types=1);

use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\AccountWidget;
use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\AppInfoWidget;
use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\UserAccessHeatmapWidget;
use App\Filament\Pages\Dashboard;
use Filament\Facades\Filament;

it('registers the custom dashboard and saas widgets on sysadmin and tenant panels', function (string $panelId): void {
    $panel = Filament::getPanel($panelId);

    expect($panel->getPages())->toContain(Dashboard::class)
        ->and($panel->getWidgets())->toContain(
            AccountWidget::class,
            AppInfoWidget::class,
            UserAccessHeatmapWidget::class,
        )
        ->and($panel->hasPlugin('filament-saas-dashboard'))->toBeTrue()
        ->and($panel->hasPlugin('filament-hover-sidebar'))->toBeTrue()
        ->and($panel->hasPlugin('filament-developer-logins'))->toBeTrue();
})->with(['sysadmin', 'tenant']);

it('provides curated 12-column default grid coordinates including minimum heatmap height', function (): void {
    $dashboard = new class extends Dashboard
    {
        /**
         * @return array<class-string, array{x: int, y: int, w: int, h: int, visible: bool}>
         */
        public function exposeCuratedLayout(): array
        {
            return $this->getCuratedWidgetGridLayout();
        }
    };

    $layout = $dashboard->exposeCuratedLayout();

    expect($layout)->toHaveKeys([
        AccountWidget::class,
        AppInfoWidget::class,
        UserAccessHeatmapWidget::class,
    ])
        ->and($layout[AccountWidget::class]['w'])->toBe(6)
        ->and($layout[AppInfoWidget::class]['w'])->toBe(6)
        ->and($layout[UserAccessHeatmapWidget::class]['w'])->toBe(12)
        ->and($layout[UserAccessHeatmapWidget::class]['h'])->toBeGreaterThanOrEqual(9);
});
