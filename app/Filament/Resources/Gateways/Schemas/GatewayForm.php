<?php

namespace App\Filament\Resources\Gateways\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GatewayForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Portal / Link')
                    ->required()
                    ->maxLength(255),

                TextInput::make('description')
                    ->label('Keterangan')
                    ->maxLength(255),

                TextInput::make('icon')
                    ->label('Ikon')
                    ->required()
                    ->maxLength(255),

                TextInput::make('link')
                    ->label('URL Tujuan')
                    ->required()
                    ->url()
                    ->maxLength(255),
            ]);
    }
}
