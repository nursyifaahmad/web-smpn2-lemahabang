<?php

namespace App\Http\Controllers;

use App\Services\GuidebookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class GuidebookController extends Controller
{
    public function __construct(
        private readonly GuidebookService $guidebooks
    ) {}

    public function printGuru(Request $request): Response|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/guru/login');
        }

        $user = Auth::user();
        if (! $user || (! $user->isGuru() && ! $user->isAdmin())) {
            abort(403, 'Akses ditolak.');
        }

        $html = $this->guidebooks->loadHydratedHtml($request, 'guru');

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    public function printAdmin(Request $request): Response|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/admin/login');
        }

        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Panduan cetak Portal Admin hanya dapat diakses oleh Administrator Website.');
        }

        $html = $this->guidebooks->loadHydratedHtml($request, 'admin');

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
