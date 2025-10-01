<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('question')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('answer')
                    ->required()
                    ->columnSpanFull(),
                \Filament\Forms\Components\Select::make('type')
                    ->required()
                    ->options([
                        'product-quality' => 'Product & Quality',
                        'order-delivery' => 'Order & Delivery',
                        'partnership-business' => 'Partnership & Business',
                    ]),
            ]);
    }
}
