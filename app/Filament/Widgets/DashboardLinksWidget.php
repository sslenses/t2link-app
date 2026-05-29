<?php

namespace App\Filament\Widgets;

use App\Models\Gateway;
use Filament\Widgets\Widget;

class DashboardLinksWidget extends Widget
{
    protected string $view = 'filament.widgets.dashboard-links-widget';

    protected int | string | array $columnSpan = 'full';

    // Variabel untuk menampung teks pencarian dari Livewire
    public ?string $search = null;

    protected function getViewData(): array
    {
        $query = Gateway::query();

        // Jika ada teks di kotak pencarian, filter berdasarkan nama atau keterangan
        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        return [
            'gateways' => $query->get(),
        ];
    }
}
