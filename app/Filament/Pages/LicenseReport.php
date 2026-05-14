<?php

namespace App\Filament\Pages;

use App\Models\LicenseAssignment;
use Filament\Pages\Page;

use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;

use Filament\Tables\Columns\TextColumn;

class LicenseReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.license-report';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                LicenseAssignment::query()
            )

            ->columns([

                TextColumn::make('user.name')
                    ->label('Colaborador'),

                TextColumn::make('license.software_name')
                    ->label('Software'),

                TextColumn::make('assigned_at')
                    ->label('Asignado')
                    ->date('d/m/Y'),
            ]);
    }
}
