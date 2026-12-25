<?php

namespace App\Filament\Resources\CbtQuestionBanks;

use App\Filament\Resources\CbtQuestionBanks\Pages\CreateCbtQuestionBank;
use App\Filament\Resources\CbtQuestionBanks\Pages\EditCbtQuestionBank;
use App\Filament\Resources\CbtQuestionBanks\Pages\ListCbtQuestionBanks;
use App\Filament\Resources\CbtQuestionBanks\Schemas\CbtQuestionBankForm;
use App\Filament\Resources\CbtQuestionBanks\Tables\CbtQuestionBanksTable;
use App\Models\CbtQuestionBank;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CbtQuestionBankResource extends Resource
{
    protected static ?string $model = CbtQuestionBank::class;

    protected static ?string $navigationLabel = 'Bank & Butir Soal';

    protected static ?string $modelLabel = 'Bank Soal';

    protected static ?string $pluralModelLabel = 'Bank Soal CBT';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isGuru()
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Jika yang login adalah Guru, hanya tampilkan bank soal buatannya sendiri
        if (auth()->user()?->isGuru()) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return CbtQuestionBankForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CbtQuestionBanksTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCbtQuestionBanks::route('/'),
            'create' => CreateCbtQuestionBank::route('/create'),
            'edit' => EditCbtQuestionBank::route('/{record}/edit'),
        ];
    }
}

