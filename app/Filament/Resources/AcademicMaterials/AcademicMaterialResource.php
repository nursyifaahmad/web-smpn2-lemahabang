<?php

namespace App\Filament\Resources\AcademicMaterials;

use App\Filament\Resources\AcademicMaterials\Pages\CreateAcademicMaterial;
use App\Filament\Resources\AcademicMaterials\Pages\EditAcademicMaterial;
use App\Filament\Resources\AcademicMaterials\Pages\ListAcademicMaterials;
use App\Filament\Resources\AcademicMaterials\Schemas\AcademicMaterialForm;
use App\Filament\Resources\AcademicMaterials\Tables\AcademicMaterialsTable;
use App\Models\AcademicMaterial;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AcademicMaterialResource extends Resource
{
    protected static ?string $model = AcademicMaterial::class;

    protected static ?string $navigationLabel = 'Materi & Modul Ajar (PDF)';

    protected static ?string $modelLabel = 'Materi Ajar';

    protected static ?string $pluralModelLabel = 'Materi & Modul Ajar';

    protected static \UnitEnum|string|null $navigationGroup = 'Akademik & Pembelajaran';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowDown;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isGuru()
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function form(Schema $schema): Schema
    {
        return AcademicMaterialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicMaterialsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Jika login sebagai Guru, hanya tampilkan materi miliknya sendiri
        if (auth()->user()?->isGuru()) {
            $query->where('user_id', auth()->id());
        }

        return $query;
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
            'index' => ListAcademicMaterials::route('/'),
            'create' => CreateAcademicMaterial::route('/create'),
            'edit' => EditAcademicMaterial::route('/{record}/edit'),
        ];
    }
}

