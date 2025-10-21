<?php

namespace App\Filament\Resources\TestimonialCollaborators;

use App\Filament\Resources\TestimonialCollaborators\Pages\CreateTestimonialCollaborator;
use App\Filament\Resources\TestimonialCollaborators\Pages\EditTestimonialCollaborator;
use App\Filament\Resources\TestimonialCollaborators\Pages\ListTestimonialCollaborators;
use App\Filament\Resources\TestimonialCollaborators\Schemas\TestimonialCollaboratorForm;
use App\Filament\Resources\TestimonialCollaborators\Tables\TestimonialCollaboratorsTable;
use App\Models\TestimonialCollaborator;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TestimonialCollaboratorResource extends Resource
{
    protected static ?string $model = TestimonialCollaborator::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleOvalLeftEllipsis;

    protected static ?string $recordTitleAttribute = 'Testimonial Collaborator';

    public static function form(Schema $schema): Schema
    {
        return TestimonialCollaboratorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestimonialCollaboratorsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestimonialCollaborators::route('/'),
            'create' => CreateTestimonialCollaborator::route('/create'),
            'edit' => EditTestimonialCollaborator::route('/{record}/edit'),
        ];
    }
}
