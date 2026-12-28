<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use A2Insights\FilamentSaas\Dashboard\Filament\Pages\Dashboard as SaasDashboard;
use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\AccountWidget;
use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\AppInfoWidget;
use A2Insights\FilamentSaas\Dashboard\Filament\Widgets\UserAccessHeatmapWidget;
use JohnRivera7\FilamentWidgetGrid\Concerns\HasWidgetGrid;

class Dashboard extends SaasDashboard
{
    use HasWidgetGrid {
        getVisibleWidgetGridLayout as getTraitVisibleWidgetGridLayout;
    }

    /**
     * @return array<int, array{widget: string, x: int, y: int, w: int, h: int, visible: bool}>
     */
    public function getVisibleWidgetGridLayout(): array
    {
        $items = $this->getTraitVisibleWidgetGridLayout();

        foreach ($items as &$item) {
            if ($item['widget'] === UserAccessHeatmapWidget::class) {
                $item['h'] = max($item['h'], 9);
            }
        }
        unset($item);

        $visible = array_values(array_filter(
            $items,
            static fn (array $item): bool => $item['visible'],
        ));

        usort($visible, static function (array $a, array $b): int {
            $byY = $a['y'] <=> $b['y'];

            return $byY !== 0 ? $byY : ($a['x'] <=> $b['x']);
        });

        return $visible;
    }

    /**
     * Curated 12-column default grid coordinates for SaaS panels.
     *
     * @return array<class-string, array{x: int, y: int, w: int, h: int, visible: bool}>
     */
    protected function getCuratedWidgetGridLayout(): array
    {
        return [
            AccountWidget::class => [
                'x' => 0,
                'y' => 0,
                'w' => 6,
                'h' => 2,
                'visible' => true,
            ],
            AppInfoWidget::class => [
                'x' => 6,
                'y' => 0,
                'w' => 6,
                'h' => 2,
                'visible' => true,
            ],
            UserAccessHeatmapWidget::class => [
                'x' => 0,
                'y' => 2,
                'w' => 12,
                'h' => 9,
                'visible' => true,
            ],
        ];
    }

    /**
     * @param  array<int, string>  $allowed
     * @return array<int, array{widget: string, x: int, y: int, w: int, h: int, visible: bool}>
     */
    protected function defaultPackedLayout(array $allowed): array
    {
        return parent::defaultPackedLayout($allowed);
    }
}
