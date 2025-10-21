<?php

namespace App\Filament\Resources\TestimonialCollaborators\Pages;

use App\Filament\Resources\TestimonialCollaborators\TestimonialCollaboratorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTestimonialCollaborator extends EditRecord
{
    protected static string $resource = TestimonialCollaboratorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
