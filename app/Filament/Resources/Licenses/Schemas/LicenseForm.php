<?php

namespace App\Filament\Resources\Licenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class LicenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('provider_id')
                    ->relationship('provider', 'name')
                    ->label('Proveedor')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('software_name')
                    ->label('Software')
                    ->required(),
                TextInput::make('license_key')
                    ->label('Clave de Licencia')
                    ->required(),
                DatePicker::make('start_date')
                    ->label('Fecha de Inicio')
                    ->required(),
                DatePicker::make('end_date')
                    ->label('Fecha de Caducidad'),
                TextInput::make('seats')
                    ->label('Disponibles')
                    ->required()
                    ->numeric()
                    ->default(1),
                Select::make('status')
                    ->label('Estado')
                    ->required()
                    ->default('active')
                    ->options([
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                    ]),
            ]);
    }
}
