<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static string $view = 'filament.pages.dashboard';

    public function getColumns(): int|string|array
    {
        return [
            'md' => 2,
            'xl' => 12,
        ];
    }

    public function getWidgets(): array
    {
        return collect(parent::getWidgets())
            ->filter(fn ($widget) => $widget::canView())
            ->toArray();
    }
}