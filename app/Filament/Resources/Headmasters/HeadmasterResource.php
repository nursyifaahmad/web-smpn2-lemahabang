<?php

namespace App\Filament\Resources\Headmasters;

use App\Filament\Resources\Headmasters\Pages\CreateHeadmaster;
use App\Filament\Resources\Headmasters\Pages\EditHeadmaster;
use App\Filament\Resources\Headmasters\Pages\ListHeadmasters;
use App\Filament\Resources\Headmasters\Schemas\HeadmasterForm;
use App\Filament\Resources\Headmasters\Tables\HeadmastersTable;
use App\Models\Headmaster;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HeadmasterResource extends Resource
{
    protected static ?string $model = Headmaster::class;

    protected static ?string $navigationLabel = 'Kepala Sekolah (Masa ke Masa)';

    protected static ?string $modelLabel = 'Kepala Sekolah';

    protected static ?string $pluralModelLabel = 'Riwayat Kepala Sekolah';

    protected static \UnitEnum|string|null $navigationGroup = 'Kepegawaian & Profil';

    protected static ?int $navigationSort = 0;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return HeadmasterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeadmastersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeadmasters::route('/'),
            'create' => CreateHeadmaster::route('/create'),
            'edit' => EditHeadmaster::route('/{record}/edit'),
        ];
    }
}
