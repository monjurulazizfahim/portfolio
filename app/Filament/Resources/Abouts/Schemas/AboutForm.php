<?php

namespace App\Filament\Resources\Abouts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AboutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->label('Full Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('designation')
                    ->label('Designation')
                    ->maxLength(255),

                FileUpload::make('profile_photo')
                    ->label('Profile Photo')
                    ->image()
                    ->disk('public')
                    ->directory('profile'),

                FileUpload::make('resume')
                    ->label('CV / Resume')
                    ->disk('public')
                    ->directory('resume'),

                TextInput::make('email')
                    ->email(),

                TextInput::make('phone'),

                Textarea::make('address')
                    ->rows(2),

                Textarea::make('short_bio')
                    ->rows(3),

                RichEditor::make('about')
                    ->columnSpanFull(),

                TextInput::make('github'),

                TextInput::make('linkedin'),

                TextInput::make('facebook'),

                TextInput::make('youtube'),

                TextInput::make('website'),

            ]);
    }
}