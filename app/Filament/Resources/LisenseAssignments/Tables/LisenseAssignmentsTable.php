<?php

namespace App\Filament\Resources\LisenseAssignments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class LisenseAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('license.software_name')
                    ->label('Software')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Colaborador')
                    ->sortable(),
                TextColumn::make('assignedBy.name')
                    ->label('Asignado por')
                    ->sortable(),
                TextColumn::make('assigned_at')
                    ->label('Fecha de asignación')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('returned_at')
                    ->label('Fecha de caducidad o retorno')
                    ->date('d/m/Y') 
                    ->sortable(),
                IconColumn::make('active')
                    ->label('Estado')
                    ->boolean(),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
