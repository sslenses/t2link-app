<x-filament-widgets::widget>
    
    <!-- Kotak Pencarian -->
    <div style="margin-bottom: 24px;">
        <x-filament::input.wrapper>
            <x-filament::input
                type="search"
                wire:model.live="search"
                placeholder="Cari portal atau link peralatan..."
            />
        </x-filament::input.wrapper>
    </div>

    <div class="custom-grid">
        
        @foreach($gateways as $gateway)
            <a wire:key="gateway-{{ $gateway->id ?? $loop->index }}" href="{{ $gateway->link }}" target="_blank" class="custom-hover-group" style="display: block; text-decoration: none; color: inherit;">
                
                <x-filament::section style="height: 100%; margin: 0;">
                    <div style="display: flex; align-items: center; justify-content: flex-start; gap: 16px;">
                        
                        @php
                            $inputIcon = trim($gateway->icon ?: '');
                            $icon = 'heroicon-o-rocket-launch';
                            
                            if ($inputIcon !== '') {
                                // Bantu user: daftar kemungkinan nama jika diketik tanpa awalan
                                $candidates = [
                                    $inputIcon,
                                    'heroicon-o-' . $inputIcon, // Coba format garis (outline)
                                    'heroicon-s-' . $inputIcon, // Coba format blok (solid)
                                    'heroicon-m-' . $inputIcon, // Coba format mini
                                    'heroicon-c-' . $inputIcon, // Coba format micro
                                ];
                                
                                foreach ($candidates as $candidate) {
                                    try {
                                        svg($candidate); // Coba paksa render SVG-nya
                                        $icon = $candidate; // Jika tidak error, jadikan ini icon utama!
                                        break; // Hentikan pencarian
                                    } catch (\Throwable $e) {
                                        // Abaikan error, lanjut coba awalan yang lain (outline, solid, dsb)
                                    }
                                }
                            }
                        @endphp
                        <x-filament::icon :icon="$icon" class="custom-icon" style="width: 48px; height: 48px; flex-shrink: 0;" />
                        
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <h1 class="custom-title" style="margin: 0; font-size: 1.125rem; font-weight: 700; letter-spacing: -0.025em; line-height: 1.2;">{{ $gateway->name }}</h1>
                            <p class="custom-subtitle" style="margin: 0; font-size: 0.875rem; font-weight: 400; opacity: 0.65; line-height: 1.4;">{{ $gateway->description ?? 'Tidak ada keterangan' }}</p>
                            <p class="custom-link" style="margin: 0; margin-top: 2px; font-size: 0.8125rem; font-weight: 600; color: #4b5563; line-height: 1.2;">{{ str_replace(['http://', 'https://'], '', $gateway->link) }}</p>
                        </div>
                        
                    </div>
                </x-filament::section>
                
            </a>
        @endforeach
        
    </div>

    <style>
        /* Grid Kustom untuk Layout Responsif */
        .custom-grid {
            display: grid;
            grid-template-columns: 1fr; /* 1 Kolom untuk HP */
            gap: 16px; /* Jarak antar kotak */
        }
        @media (min-width: 640px) {
            .custom-grid {
                grid-template-columns: repeat(2, 1fr); /* 2 Kolom untuk Layar Besar */
            }
        }

        /* Kita sisakan bagian ini HANYA untuk efek hover, karena hover tidak bisa ditulis lewat inline style */
        .custom-hover-group section,
        .custom-hover-group .custom-title,
        .custom-hover-group .custom-subtitle,
        .custom-hover-group .custom-link,
        .custom-hover-group .custom-icon {
            transition: all 0.3s ease !important;
        }

        /* Saat disentuh mouse (Hover) */
        .custom-hover-group:hover section {
            background-color: #4b5563 !important; /* Warna Abu-abu (Grey) */
            border-color: #4b5563 !important;
        }

        .custom-hover-group:hover .custom-title,
        .custom-hover-group:hover .custom-subtitle,
        .custom-hover-group:hover .custom-link,
        .custom-hover-group:hover .custom-icon {
            color: #ffffff !important; /* Teks & Icon jadi putih */
            opacity: 1 !important;
        }
    </style>
    
</x-filament-widgets::widget>