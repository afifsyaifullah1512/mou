<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mou;

class ShareNotifications
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // MOU sisa <= 6 bulan
            $warningSoon = Mou::where('status', 'active')
                ->whereDate('valid_until', '>', now())
                ->whereDate('valid_until', '<=', now()->addMonths(6))
                ->orderBy('valid_until')
                ->get(['id', 'title', 'valid_until']);

            $criticalCount = $warningSoon->filter(fn($m) => $m->valid_until->lte(now()->addMonths(3)))->count();

            $notifItems = $warningSoon->map(fn($m) => [
                'title'       => $m->title,
                'valid_until' => $m->valid_until->format('d M Y'),
                'level'       => $m->valid_until->lte(now()->addMonths(3)) ? 'critical' : 'warning',
            ]);

            session([
                'notif_warning_count'  => $warningSoon->count(),
                'notif_critical_count' => $criticalCount,
                'notif_items'          => $notifItems,
            ]);
        }

        return $next($request);
    }
}
