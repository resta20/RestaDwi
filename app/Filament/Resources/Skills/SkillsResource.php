<?php

namespace App\Filament\Resources\Skills;

use App\Filament\Resources\Skills\Pages\CreateSkills;
use App\Filament\Resources\Skills\Pages\EditSkills;
use App\Filament\Resources\Skills\Pages\ListSkills;
use App\Models\Skill;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class SkillsResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;
    protected static ?string $navigationLabel = 'Skills';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category')
                ->options([
                    'Design'      => 'Design / Editing',
                    'Programming' => 'Programming / HTML',
                    'Makeup'      => 'Makeup',
                    'Art'         => 'Art / Tari',
                ])
                ->required(),
            TextInput::make('name')->required(),
            TextInput::make('percentage')->numeric()->minValue(0)->maxValue(100)->required(),
            FileUpload::make('icon')
                ->label('Foto Kategori (bulat)')
                ->image()
                ->directory('skills')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('icon')->label('Foto')->circular(),
                TextColumn::make('category')->sortable()->searchable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('percentage')->suffix('%'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSkills::route('/'),
            'create' => CreateSkills::route('/create'),
            'edit' => EditSkills::route('/{record}/edit'),
        ];
    }
}