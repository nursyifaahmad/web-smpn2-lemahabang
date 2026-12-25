<?php

namespace App\Filament\Resources\CbtStudents;

use App\Filament\Resources\CbtStudents\Pages\ListCbtStudents;
use App\Filament\Resources\CbtStudents\Schemas\CbtStudentForm;
use App\Filament\Resources\CbtStudents\Tables\CbtStudentsTable;
use App\Models\CbtStudent;
use App\Models\CbtTeacherClassroom;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CbtStudentResource extends Resource
{
    protected static ?string $model = CbtStudent::class;

    protected static ?string $navigationLabel = 'Data Siswa Kelas Saya';

    protected static ?string $modelLabel = 'Siswa CBT';

    protected static ?string $pluralModelLabel = 'Data Siswa Kelas Saya';

    protected static \UnitEnum|string|null $navigationGroup = 'CBT & Evaluasi Siswa';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isGuru()
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->where('is_active', true);

        $user = auth()->user();
        if (! $user || ! $user->isGuru()) {
            return $query->whereRaw('1 = 0');
        }

        $assignments = CbtTeacherClassroom::query()
            ->where('user_id', $user->id)
            ->get(['idp_school_class_id', 'classroom']);

        if ($assignments->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        $classIds = $assignments->pluck('idp_school_class_id')
            ->filter(fn ($id) => (int) $id > 0)
            ->unique()
            ->values()
            ->all();

        $classNames = $assignments->pluck('classroom')
            ->filter(fn ($name) => trim((string) $name) !== '')
            ->unique()
            ->values()
            ->all();

        return $query->where(function (Builder $sub) use ($classIds, $classNames): void {
            if ($classIds !== []) {
                $sub->whereIn('idp_school_class_id', $classIds);
            }
            if ($classNames !== []) {
                $method = $classIds !== [] ? 'orWhereIn' : 'whereIn';
                $sub->{$method}('classroom', $classNames);
            }
        });
    }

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
        ];
    }
}
