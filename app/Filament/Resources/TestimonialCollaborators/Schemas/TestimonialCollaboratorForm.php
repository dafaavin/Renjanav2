<?php

namespace App\Filament\Resources\TestimonialCollaborators\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestimonialCollaboratorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                \Filament\Forms\Components\FileUpload::make('picture')
                    ->required()
                    ->acceptedFileTypes(['image/*'])
                    ->directory('partner-picture')
                    ->disk('public'),
                // ->columnSpanFull(),
                TextInput::make('job_title')
                    ->required(),
                TextInput::make('city')
                    ->required(),
                Textarea::make('comment')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('rate')
                    ->required()
                    ->numeric(),
            ]);
    }
}
