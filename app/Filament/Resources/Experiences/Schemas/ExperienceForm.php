<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('company_name')
                    ->label('Company Name')
                    ->required(),

                TextInput::make('job_title')
                    ->label('Job Title')
                    ->required(),

                TextInput::make('location')
                    ->label('Location'),

                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->required(),

                DatePicker::make('end_date')
                    ->label('End Date'),

                Toggle::make('is_current')
                    ->label('Current Job')
                    ->default(false),

                Textarea::make('description')
                    ->rows(5)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),

            ]);
    }
}