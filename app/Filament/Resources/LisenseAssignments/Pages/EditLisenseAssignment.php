<?php

namespace App\Filament\Resources\LisenseAssignments\Pages;

use App\Filament\Resources\LisenseAssignments\LisenseAssignmentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditLisenseAssignment extends EditRecord
{
    protected static string $resource = LisenseAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
