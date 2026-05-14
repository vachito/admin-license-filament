<?php

namespace App\Filament\Resources\LisenseAssignments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LisenseAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('license_id')
                    ->label('Licencia')
                    ->relationship('license', 'software_name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('employee_id')
                    ->required()
                    ->label('Colaborador')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Hidden::make('assigned_by')
                    ->default(auth()->id()),
                DatePicker::make('assigned_at')
                    ->label('Fecha de asignación')
                    ->default(now())
                    ->required(),
                DatePicker::make('returned_at')
                ->label('Fecha de caducidad'),
                Toggle::make('active')
                    ->required()
                    ->default(true),
            ]);
    }
}
