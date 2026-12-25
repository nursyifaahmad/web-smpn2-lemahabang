<?php

namespace App\Http\Controllers;

use App\Services\CbtScoreExportService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CbtScoreExportController extends Controller
{
    public function __construct(
        private readonly CbtScoreExportService $exporter
    ) {}

    public function excel(Request $request): BinaryFileResponse|RedirectResponse
    {
        $user = $this->resolveAuthorizedTeacher();
        if ($user instanceof RedirectResponse) {
            return $user;
        }

        $filters = $this->validateFilters($request);

        try {
            $dataset = $this->exporter->buildDataset($user, $filters);
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        }

        $filePath = $this->exporter->generateExcelFile($dataset);
        $filename = $this->exporter->buildFilename($dataset, 'xlsx');

        return response()
            ->download($filePath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ])
            ->deleteFileAfterSend(true);
    }

    public function pdf(Request $request): Response|RedirectResponse
    {
        $user = $this->resolveAuthorizedTeacher();
        if ($user instanceof RedirectResponse) {
            return $user;
        }

        $filters = $this->validateFilters($request);

        try {
            $dataset = $this->exporter->buildDataset($user, $filters);
        } catch (AuthorizationException $e) {
            abort(403, $e->getMessage());
        }

        $pdf = $this->exporter->generatePdf($dataset);
        $filename = $this->exporter->buildFilename($dataset, 'pdf');

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    private function resolveAuthorizedTeacher(): \App\Models\User|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/guru/login');
        }

        $user = Auth::user();
        if (! $user || ! $user->isGuru()) {
            abort(403, 'Export nilai CBT hanya dapat diakses oleh akun Guru.');
        }

        return $user;
    }

    /**
     * @return array{
     *     exam_id: int|null,
     *     classroom: string|null,
     *     status: string,
     *     include_unstarted: bool,
     *     sort: string
     * }
     */
    private function validateFilters(Request $request): array
    {
        $validated = $request->validate([
            'exam_id' => ['nullable', 'integer', 'min:1'],
            'classroom' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', 'in:all,submitted,active,not_started'],
            'include_unstarted' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:name_asc,score_desc,score_asc,submitted_desc'],
        ]);

        return [
            'exam_id' => isset($validated['exam_id']) ? (int) $validated['exam_id'] : null,
            'classroom' => isset($validated['classroom']) ? trim((string) $validated['classroom']) : null,
            'status' => (string) ($validated['status'] ?? 'all'),
            'include_unstarted' => (bool) ($validated['include_unstarted'] ?? false),
            'sort' => (string) ($validated['sort'] ?? 'name_asc'),
        ];
    }
}
