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

        $newCount = (int) ($counts['new'] ?? 0);
        $readCount = (int) ($counts['read'] ?? 0);
        $repliedCount = (int) ($counts['replied'] ?? 0);
        $archivedCount = (int) ($counts['archived'] ?? 0);

        return Inertia::render('Dashboard', [
            'enquiries' => ContactEnquiry::query()
                ->latest()
                ->limit(50)
                ->get(),
            'stats' => [
                'total' => $newCount + $readCount + $repliedCount + $archivedCount,
                'new' => $newCount,
                'read' => $readCount,
                'replied' => $repliedCount,
                'archived' => $archivedCount,
            ],
        ]);
    }
}
