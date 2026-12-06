<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $counts = ContactEnquiry::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $stats = ['total' => 0];

        foreach (ContactEnquiry::STATUSES as $status) {
            $count = (int) ($counts[$status] ?? 0);
            $stats[$status] = $count;
            $stats['total'] += $count;
        }

        return Inertia::render('Dashboard', [
            'enquiries' => ContactEnquiry::query()
                ->latest()
                ->limit(50)
                ->get(),
            'stats' => $stats,
        ]);
    }
}
