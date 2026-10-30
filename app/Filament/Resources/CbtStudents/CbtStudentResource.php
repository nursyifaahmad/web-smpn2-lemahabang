<?php

namespace App\Filament\Resources\CbtStudents;

use App\Filament\Resources\CbtStudents\Pages\CreateCbtStudent;
use App\Filament\Resources\CbtStudents\Pages\EditCbtStudent;
use App\Filament\Resources\CbtStudents\Pages\ListCbtStudents;
use App\Filament\Resources\CbtStudents\Schemas\CbtStudentForm;
use App\Filament\Resources\CbtStudents\Tables\CbtStudentsTable;
use App\Models\CbtStudent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CbtStudentResource extends Resource
{
    protected static ?string $model = CbtStudent::class;

    protected static ?string $navigationLabel = 'Data Siswa CBT';

    protected static ?string $modelLabel = 'Siswa CBT';

    protected static ?string $pluralModelLabel = 'Data Siswa CBT';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CbtStudentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CbtStudentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCbtStudents::route('/'),
            'create' => CreateCbtStudent::route('/create'),
            'edit' => EditCbtStudent::route('/{record}/edit'),
        ];
    }
}
