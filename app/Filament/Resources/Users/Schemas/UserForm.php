<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->hiddenOn('edit')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->hiddenOn('edit')
                    ->label('Contraseña')
                    ->password()
                    ->required(),
            ]);
    }
}
