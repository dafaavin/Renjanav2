<?php

namespace App\Filament\Resources\TestimonialCollaborators\Pages;

use App\Filament\Resources\TestimonialCollaborators\TestimonialCollaboratorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestimonialCollaborators extends ListRecords
{
    protected static string $resource = TestimonialCollaboratorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
