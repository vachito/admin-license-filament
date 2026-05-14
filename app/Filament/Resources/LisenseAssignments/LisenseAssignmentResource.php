<?php

namespace App\Filament\Resources\LisenseAssignments;

use App\Filament\Resources\LisenseAssignments\Pages\CreateLisenseAssignment;
use App\Filament\Resources\LisenseAssignments\Pages\EditLisenseAssignment;
use App\Filament\Resources\LisenseAssignments\Pages\ListLisenseAssignments;
use App\Filament\Resources\LisenseAssignments\Schemas\LisenseAssignmentForm;
use App\Filament\Resources\LisenseAssignments\Tables\LisenseAssignmentsTable;
use App\Models\LicenseAssignment;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LisenseAssignmentResource extends Resource
{
    protected static ?string $model = LicenseAssignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Assigment';

    protected static ?string $navigationLabel = 'Asignaciones';
    protected static ?string $modelLabel = 'Asignación';
    protected static ?string $pluralModelLabel = 'Asignaciones';
    protected static UnitEnum|string|null $navigationGroup = 'Gestión de Licencias';

    public static function form(Schema $schema): Schema
    {
        return LisenseAssignmentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LisenseAssignmentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLisenseAssignments::route('/'),
            'create' => CreateLisenseAssignment::route('/create'),
            'edit' => EditLisenseAssignment::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
