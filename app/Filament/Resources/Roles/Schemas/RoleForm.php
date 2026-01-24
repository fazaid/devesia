<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                MultiSelect::make('permissions')
                    ->relationship('permissions', 'name')
                    ->options(Permission::pluck('name', 'id'))
                    ->searchable()
                    ->label('Assign Permissions'),
            ]);
    }
}
