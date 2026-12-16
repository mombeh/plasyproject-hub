<?php

namespace App\Http\Controllers;

use App\Models\LearningResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LearningResourceController extends Controller
{
    public function download(LearningResource $learningResource): StreamedResponse|RedirectResponse
    {
        abort_unless($learningResource->status === 'published', 404);

        if (! $learningResource->file_path && $learningResource->external_url) {
            return redirect()->away($learningResource->external_url);
        }

        abort_unless(
            $learningResource->file_path
            && Storage::disk('public')->exists($learningResource->file_path),
            404
        );

        return Storage::disk('public')->download(
            $learningResource->file_path,
            $learningResource->original_filename ?: basename($learningResource->file_path)
        );
    }
}
