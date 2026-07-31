<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->label('Skill Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('icon')
                    ->label('Icon (Optional)')
                    ->placeholder('fab fa-laravel'),

                TextInput::make('percentage')
                    ->label('Percentage')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),

                TextInput::make('category')
                    ->label('Category')
                    ->placeholder('Backend / Frontend'),

                TextInput::make('sort_order')
                    ->label('Sort Order')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),

            ]);
    }
}