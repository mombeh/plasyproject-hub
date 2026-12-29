<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfessionalDocumentController extends Controller
{
    public function downloadCv(): StreamedResponse|RedirectResponse
    {
        $cv = ProfessionalDocument::query()
            ->published()
            ->primaryCv()
            ->first();

        if (! $cv) {
            return redirect()->route('home')
                ->with('error', 'No published CV is currently available for download.');
        }

        if (! $cv->file_path || ! Storage::disk('public')->exists($cv->file_path)) {
            return redirect()->route('home')
                ->with('error', 'CV file not found. Please contact the administrator.');
        }

        return Storage::disk('public')->download(
            $cv->file_path,
            $cv->original_filename ?: 'cv.'.$cv->file_type
        );
    }

    public function download(ProfessionalDocument $document): StreamedResponse|RedirectResponse
    {
        abort_unless($document->status === 'published', 404);

        if (! $document->file_path || ! Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return Storage::disk('public')->download(
            $document->file_path,
            $document->original_filename ?: basename($document->file_path)
        );
    }
}
