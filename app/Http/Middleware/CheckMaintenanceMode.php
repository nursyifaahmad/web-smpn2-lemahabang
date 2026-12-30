<?php

namespace App\Http\Middleware;

use App\Models\MaintenanceSetting;
use App\Models\SchoolProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $state = MaintenanceSetting::resolvedState();

        if (! $state['is_enabled']) {
            return $next($request);
        }

        // 1. Healthcheck & seluruh rute Portal Admin SELALU lolos (anti-lockout Admin)
        if ($request->is('up') || $request->is('admin') || $request->is('admin/*')) {
            return $next($request);
        }

        // 2. Pengguna yang login sebagai Admin SELALU lolos untuk memeriksa tampilan website
        $user = $request->user();
        if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return $next($request);
        }

        // 3. Permintaan Livewire dari Portal Admin (mis. /admin/login) tetap lolos
        if ($request->is('livewire/*') || $request->hasHeader('X-Livewire')) {
            $refererPath = (string) parse_url((string) $request->headers->get('referer', ''), PHP_URL_PATH);
            if ($refererPath === '/admin' || str_starts_with($refererPath, '/admin/')) {
                return $next($request);
            }
        }

        // 4. Jika cakupan hanya portal_only, izinkan halaman publik biasa (Beranda, Berita, Profil, SPMB)
        if ($state['scope'] === MaintenanceSetting::SCOPE_PORTAL_ONLY) {
            $isRestrictedPortal = $request->is('guru')
                || $request->is('guru/*')
                || $request->is('cbt')
                || $request->is('cbt/*')
                || $request->is('akademik')
                || $request->is('akademik/*')
                || $request->is('sso')
                || $request->is('sso/*');

            if (! $isRestrictedPortal) {
                return $next($request);
            }
        }

        // 5. Respons JSON untuk permintaan AJAX / API (mis. autosave jawaban CBT)
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'maintenance' => true,
                'title' => $state['title'],
                'message' => $state['message'],
                'estimated_end_at' => $state['estimated_end_at']?->timezone('Asia/Jakarta')->toIso8601String(),
            ], 503)->header('Retry-After', '300');
        }

        $profile = null;
        try {
            $profile = SchoolProfile::query()->first();
        } catch (\Throwable) {
            $profile = null;
        }

        return response()
            ->view('maintenance', [
                'maintenance' => $state,
                'schoolName' => $profile?->school_name ?: 'SMP Negeri 2 Lemahabang',
                'schoolEmail' => $profile?->email ?: 'info@smpn2lemahabang.sch.id',
                'schoolPhone' => $profile?->phone,
            ], 503)
            ->header('Retry-After', '300');
    }
}
