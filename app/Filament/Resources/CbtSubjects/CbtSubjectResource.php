<?php

namespace App\Filament\Resources\CbtSubjects;

use App\Filament\Resources\CbtSubjects\Pages\CreateCbtSubject;
use App\Filament\Resources\CbtSubjects\Pages\EditCbtSubject;
use App\Filament\Resources\CbtSubjects\Pages\ListCbtSubjects;
use App\Filament\Resources\CbtSubjects\Schemas\CbtSubjectForm;
use App\Filament\Resources\CbtSubjects\Tables\CbtSubjectsTable;
use App\Models\CbtSubject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CbtSubjectResource extends Resource
{
    protected static ?string $model = CbtSubject::class;

    protected static ?string $navigationLabel = 'Mata Pelajaran CBT';

    protected static ?string $modelLabel = 'Mata Pelajaran';

    protected static ?string $pluralModelLabel = 'Mata Pelajaran CBT';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 5;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return CbtSubjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CbtSubjectsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCbtSubjects::route('/'),
            'create' => CreateCbtSubject::route('/create'),
            'edit' => EditCbtSubject::route('/{record}/edit'),
        ];
    }
}
