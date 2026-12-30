<?php

namespace App\Filament\Pages;

use App\Services\ChangelogService;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class UpdateLogs extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|UnitEnum|null $navigationGroup = 'Bantuan & Panduan';

    protected static ?string $navigationLabel = 'Log Update';

    protected static ?string $title = 'Log Update & Catatan Rilis Website';

    protected static ?string $slug = 'log-update';

    protected static ?int $navigationSort = 101;

    protected string $view = 'filament.pages.update-logs';

    public string $typeFilter = 'all';

    public string $searchQuery = '';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && ($user->isGuru() || $user->isAdmin());
    }

    public static function getNavigationBadge(): ?string
    {
        return 'v' . ltrim((string) config('app.version', '1.0.0'), 'vV');
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public function setTypeFilter(string $type): void
    {
        if (in_array($type, ['all', 'major', 'minor', 'patch'], true)) {
            $this->typeFilter = $type;
        }
    }

    /**
     * @return array{
     *   app_version: string,
     *   total_releases: int,
     *   minor_count: int,
     *   patch_count: int,
     *   entries: list<array<string, mixed>>
     * }
     */
    public function getChangelogData(): array
    {
        $all = app(ChangelogService::class)->parseEntries();
        $keyword = mb_strtolower(trim($this->searchQuery), 'UTF-8');

        $filtered = array_values(array_filter($all, function (array $entry) use ($keyword): bool {
            if ($this->typeFilter !== 'all' && $entry['type'] !== $this->typeFilter) {
                return false;
            }

            if ($keyword !== '' && ! str_contains($entry['search_blob'], $keyword)) {
                return false;
            }

            return true;
        }));

        return [
            'app_version' => 'v' . ltrim((string) config('app.version', '1.0.0'), 'vV'),
            'total_releases' => count($all),
            'minor_count' => count(array_filter($all, fn (array $e): bool => in_array($e['type'], ['major', 'minor'], true))),
            'patch_count' => count(array_filter($all, fn (array $e): bool => $e['type'] === 'patch')),
            'entries' => $filtered,
        ];
    }
}
