<?php

namespace App\Filament\Widgets;

use App\Models\AcademicMaterial;
use App\Models\Achievement;
use App\Models\Post;
use App\Models\SpmbInfo;
use App\Models\TeacherStaff;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = auth()->user();

        if ($user && $user->isGuru()) {
            $myMaterialsCount = AcademicMaterial::where('user_id', $user->id)->count();
            $myDownloads = AcademicMaterial::where('user_id', $user->id)->sum('download_count');
            $totalSchoolMaterials = AcademicMaterial::count();

            return [
                Stat::make('Modul Ajar Saya', $myMaterialsCount . ' Berkas')
                    ->description('Materi & modul yang Anda terbitkan')
                    ->descriptionIcon('heroicon-m-document-text')
                    ->color('primary'),

                Stat::make('Total Diunduh Siswa', $myDownloads . ' Kali')
                    ->description('Jumlah siswa yang mengunduh modul Anda')
                    ->descriptionIcon('heroicon-m-arrow-down-tray')
                    ->color('success'),

                Stat::make('Total Materi Sekolah', $totalSchoolMaterials . ' Materi')
                    ->description('Seluruh materi guru SMPN 2 Lemahabang')
                    ->descriptionIcon('heroicon-m-book-open')
                    ->color('info'),
            ];
        }

        // Admin view
        $guruCount = TeacherStaff::guru()->count();
        $tuCount = TeacherStaff::stafTu()->count();
        $materialsCount = AcademicMaterial::count();
        $totalDownloads = AcademicMaterial::sum('download_count');
        $postsCount = Post::count();
        $achievementsCount = Achievement::count();
        $activeSpmb = SpmbInfo::where('is_active', true)->exists();

        return [
            Stat::make('Dewan Guru (PTK)', $guruCount . ' Orang')
                ->description('33 Tenaga Pendidik aktif')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('Staf Tata Usaha', $tuCount . ' Orang')
                ->description('Tenaga Kependidikan')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Materi & Modul PDF', $materialsCount . ' Berkas')
                ->description('Total ' . $totalDownloads . ' kali diunduh siswa')
                ->descriptionIcon('heroicon-m-arrow-down-tray')
                ->color('success'),

            Stat::make('Berita & Pengumuman', $postsCount . ' Post')
                ->description('Artikel dan kabar sekolah')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('warning'),

            Stat::make('Prestasi Terdata', $achievementsCount . ' Prestasi')
                ->description('Kejuaraan tingkat kab/prov/nas')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('danger'),

            Stat::make('Status SPMB / PPDB', $activeSpmb ? 'Buka / Aktif' : 'Non-Aktif')
                ->description($activeSpmb ? 'Penerimaan Siswa Baru sedang aktif' : 'Belum masa pendaftaran')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($activeSpmb ? 'success' : 'gray'),
        ];
    }
}
