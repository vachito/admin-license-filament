<?php

namespace App\Filament\Resources\LisenseAssignments\Pages;

use App\Filament\Resources\LisenseAssignments\LisenseAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLisenseAssignments extends ListRecords
{
    protected static string $resource = LisenseAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
