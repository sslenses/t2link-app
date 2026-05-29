<?php

namespace App\Filament\Pages;

class Dashboard extends \Filament\Pages\Dashboard
{
    // Mengubah nama menu di sidebar
    protected static ?string $navigationLabel = 'Portal Link';

    // (Opsional) Mengubah judul di atas halaman
    protected static ?string $title = 'Portal Link';
}
