<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardLinksWidget;

class Dashboard extends \Filament\Pages\Dashboard
{
    // Mengubah nama menu di sidebar
    protected static ?string $navigationLabel = 'Portal Link';

    // Mengubah judul di atas halaman
    protected static ?string $title = 'Portal Link';

    // MENGAMBIL ISI (WIDGET) DASHBOARD
    public function getWidgets(): array
    {
        return [
            DashboardLinksWidget::class,
        ];
    }
}
