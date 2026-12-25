<?php

namespace App\Filament\Resources\CbtStudentAttempts;

use App\Filament\Resources\CbtStudentAttempts\Pages\CreateCbtStudentAttempt;
use App\Filament\Resources\CbtStudentAttempts\Pages\EditCbtStudentAttempt;
use App\Filament\Resources\CbtStudentAttempts\Pages\ListCbtStudentAttempts;
use App\Filament\Resources\CbtStudentAttempts\Schemas\CbtStudentAttemptForm;
use App\Filament\Resources\CbtStudentAttempts\Tables\CbtStudentAttemptsTable;
use App\Models\CbtStudentAttempt;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CbtStudentAttemptResource extends Resource
{
    protected static ?string $model = CbtStudentAttempt::class;

    protected static ?string $navigationLabel = 'Monitoring & Nilai Siswa';

    protected static ?string $modelLabel = 'Pengerjaan Ujian';

    protected static ?string $pluralModelLabel = 'Monitoring & Nilai CBT';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTv;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isGuru()
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Jika Guru, hanya tampilkan monitoring & nilai untuk ujian dari bank soal miliknya
        if (auth()->user()?->isGuru()) {
            $query->whereHas('exam.questionBank', fn ($q) => $q->where('user_id', auth()->id()));
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return CbtStudentAttemptForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CbtStudentAttemptsTable::configure($table);
    }


    public static function getPages(): array
    {
        return [
            'index' => ListCbtStudentAttempts::route('/'),
            'create' => CreateCbtStudentAttempt::route('/create'),
            'edit' => EditCbtStudentAttempt::route('/{record}/edit'),
        ];
    }
}
