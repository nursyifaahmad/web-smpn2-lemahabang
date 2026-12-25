<?php

namespace App\Filament\Resources\CbtExams;

use App\Filament\Resources\CbtExams\Pages\CreateCbtExam;
use App\Filament\Resources\CbtExams\Pages\EditCbtExam;
use App\Filament\Resources\CbtExams\Pages\ListCbtExams;
use App\Filament\Resources\CbtExams\Schemas\CbtExamForm;
use App\Filament\Resources\CbtExams\Tables\CbtExamsTable;
use App\Models\CbtExam;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CbtExamResource extends Resource
{
    protected static ?string $model = CbtExam::class;

    protected static ?string $navigationLabel = 'Jadwal & Sesi Ujian';

    protected static ?string $modelLabel = 'Jadwal Ujian';

    protected static ?string $pluralModelLabel = 'Jadwal Ujian CBT';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $recordTitleAttribute = 'title';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isGuru()
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Jika Guru, hanya tampilkan ujian yang menggunakan bank soal miliknya
        if (auth()->user()?->isGuru()) {
            $query->whereHas('questionBank', fn ($q) => $q->where('user_id', auth()->id()));
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return CbtExamForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CbtExamsTable::configure($table);
    }


    public static function getPages(): array
    {
        return [
            'index' => ListCbtExams::route('/'),
            'create' => CreateCbtExam::route('/create'),
            'edit' => EditCbtExam::route('/{record}/edit'),
        ];
    }
}
