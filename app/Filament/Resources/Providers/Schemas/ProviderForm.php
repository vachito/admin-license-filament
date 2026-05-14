<?php

namespace App\Filament\Resources\Providers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProviderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del proveedor')
                    ->description('Complete la información del proveedor')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre del proveedor')
                            ->placeholder('Ejemplo: Proveedor S.A.')    
                            ->required(),
                        TextInput::make('contact_name')
                            ->label('Nombre del contacto')
                            ->placeholder('Ejemplo: Juan Pérez')
                            ->required(),
                        TextInput::make('phone')
                            ->label('Teléfono')
                            ->tel()
                            ->placeholder('Ejemplo: 24567890')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
