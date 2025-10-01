<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\FileUpload::make('image')
                    ->required()
                    ->acceptedFileTypes(['image/*'])
                    ->directory('testimonial')
                    ->disk('public')
                    ->columnSpanFull(),
            ]);
    }
}
