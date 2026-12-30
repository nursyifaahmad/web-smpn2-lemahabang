<?php

namespace App\Filament\Pages;

use App\Models\FeedbackReport;
use App\Services\TelegramNotificationService;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Livewire\WithFileUploads;
use UnitEnum;

class TeacherFeedback extends Page
{
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static string|UnitEnum|null $navigationGroup = 'Bantuan & Panduan';

    protected static ?string $navigationLabel = 'Pengaduan & Saran';

    protected static ?string $title = 'Pengaduan Bug & Saran Fitur';

    protected static ?string $slug = 'pengaduan';

    protected static ?int $navigationSort = 102;

    protected string $view = 'filament.pages.teacher-feedback';

    public string $category = FeedbackReport::CATEGORY_BUG;

    public string $priority = FeedbackReport::PRIORITY_NORMAL;

    public string $moduleArea = 'CBT & Evaluasi Siswa';

    public string $reportTitle = '';

    public string $description = '';

    public mixed $screenshot = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null
            && ($user->isGuru() || $user->isAdmin())
            && Filament::getCurrentPanel()?->getId() === 'guru';
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function submitReport(): void
    {
        abort_unless(auth()->check(), 403);

        $this->validate([
            'category' => ['required', 'in:bug,suggestion,other'],
            'priority' => ['required', 'in:low,normal,urgent'],
            'moduleArea' => ['nullable', 'string', 'max:100'],
            'reportTitle' => ['required', 'string', 'min:5', 'max:180'],
            'description' => ['required', 'string', 'min:10', 'max:4000'],
            'screenshot' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'reportTitle.required' => 'Judul laporan/saran wajib diisi.',
            'reportTitle.min' => 'Judul terlalu singkat (minimal 5 karakter).',
            'description.required' => 'Uraian detail laporan/saran wajib diisi.',
            'description.min' => 'Tuliskan kronologi atau penjelasan minimal 10 karakter.',
            'screenshot.image' => 'Lampiran harus berupa gambar screenshot (JPG, PNG, WebP).',
            'screenshot.max' => 'Ukuran screenshot maksimal 4 MB.',
        ]);

        $screenshotPath = null;
        if ($this->screenshot) {
            $screenshotPath = $this->screenshot->store('feedback-screenshots', 'public');
        }

        $report = FeedbackReport::query()->create([
            'ticket_code' => FeedbackReport::generateTicketCode('WU'),
            'user_id' => auth()->id(),
            'category' => $this->category,
            'priority' => $this->priority,
            'module_area' => trim($this->moduleArea) !== '' ? trim($this->moduleArea) : null,
            'title' => trim($this->reportTitle),
            'description' => trim($this->description),
            'screenshot_path' => $screenshotPath,
            'status' => FeedbackReport::STATUS_NEW,
        ]);

        $manageUrl = url('/admin/pengaduan-guru');
        $tgResult = app(TelegramNotificationService::class)->sendFeedbackNotification(
            report: $report,
            portalLabel: 'PORTAL WEB UTAMA',
            manageUrl: $manageUrl
        );

        $this->reportTitle = '';
        $this->description = '';
        $this->screenshot = null;
        $this->priority = FeedbackReport::PRIORITY_NORMAL;

        $body = "Tiket {$report->ticket_code} telah diterima dan tercatat di sistem.";
        if ($tgResult['ok']) {
            $body .= ' Notifikasi langsung diteruskan ke Bot Telegram Pengelola.';
        }

        Notification::make()
            ->title('Laporan / Saran Berhasil Dikirim')
            ->body($body)
            ->success()
            ->send();
    }

    /**
     * @return Collection<int, FeedbackReport>
     */
    public function getMyReports(): Collection
    {
        return FeedbackReport::query()
            ->with('replier:id,name')
            ->where('user_id', auth()->id())
            ->latest('id')
            ->limit(30)
            ->get();
    }
}
