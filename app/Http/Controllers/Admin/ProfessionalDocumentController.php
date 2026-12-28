<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProfessionalDocumentRequest;
use App\Http\Requests\Admin\UpdateProfessionalDocumentRequest;
use App\Models\ProfessionalDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProfessionalDocumentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Documents/Index', [
            'documents' => ProfessionalDocument::query()
                ->with('author:id,name')
                ->latest('updated_at')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Documents/Create', [
            'documentTypes' => ProfessionalDocument::documentTypes(),
        ]);
    }

    public function store(StoreProfessionalDocumentRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $data['user_id'] = $request->user()->id;
            $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title']);

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $data['file_path'] = $file->store('professional-documents', 'public');
                $data['original_filename'] = $file->getClientOriginalName();
                $data['file_type'] = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'file');
                $data['file_size'] = $file->getSize();
            }

            // Handle primary CV designation
            if ($data['is_primary_cv'] ?? false) {
                ProfessionalDocument::where('is_primary_cv', true)
                    ->where('id', '!=', null)
                    ->update(['is_primary_cv' => false]);
            }

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? now())
                : null;

            ProfessionalDocument::create($data);
        });

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Professional document created successfully.');
    }

    public function edit(ProfessionalDocument $document): Response
    {
        return Inertia::render('Admin/Documents/Edit', [
            'document' => $document,
            'documentTypes' => ProfessionalDocument::documentTypes(),
        ]);
    }

    public function update(UpdateProfessionalDocumentRequest $request, ProfessionalDocument $document): RedirectResponse
    {
        DB::transaction(function () use ($request, $document) {
            $data = $request->validated();

            $data['slug'] = $this->uniqueSlug($data['slug'] ?? $document->slug, $document->id);

            if ($request->hasFile('file')) {
                if ($document->file_path) {
                    $this->deleteFileIfUnused($document->file_path, $document->id);
                }

                $file = $request->file('file');
                $data['file_path'] = $file->store('professional-documents', 'public');
                $data['original_filename'] = $file->getClientOriginalName();
                $data['file_type'] = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'file');
                $data['file_size'] = $file->getSize();
            }

            // Handle primary CV designation
            if ($data['is_primary_cv'] ?? false) {
                ProfessionalDocument::where('is_primary_cv', true)
                    ->where('id', '!=', $document->id)
                    ->update(['is_primary_cv' => false]);
            } elseif (! $request->has('is_primary_cv')) {
                // If checkbox is unchecked, explicitly set to false
                $data['is_primary_cv'] = false;
            }

            $data['published_at'] = $data['status'] === 'published'
                ? ($data['published_at'] ?? $document->published_at ?? now())
                : null;

            $document->update($data);
        });

        return redirect()
            ->route('admin.documents.index')
            ->with('success', 'Professional document updated successfully.');
    }

    public function destroy(ProfessionalDocument $document): RedirectResponse
    {
        DB::transaction(function () use ($document) {
            if ($document->file_path) {
                $this->deleteFileIfUnused($document->file_path, $document->id);
            }

            $document->delete();
        });

        return back()->with('success', 'Professional document deleted successfully.');
    }

    public function publish(ProfessionalDocument $document): RedirectResponse
    {
        \Illuminate\Support\Facades\Log::debug('publish called', ['id' => $document->id, 'before' => $document->status]);
        $updated = $document->update([
            'status' => 'published',
            'published_at' => $document->published_at ?? now(),
        ]);
        \Illuminate\Support\Facades\Log::debug('publish updated', ['updated' => $updated, 'after' => $document->status, 'fresh' => $document->fresh()->status]);

        return back()->with('success', 'Document published successfully.');
    }

    public function unpublish(ProfessionalDocument $document): RedirectResponse
    {
        $document->update([
            'status' => 'draft',
            'published_at' => null,
        ]);

        return back()->with('success', 'Document unpublished successfully.');
    }

    public function setPrimaryCv(ProfessionalDocument $document): RedirectResponse
    {
        DB::transaction(function () use ($document) {
            ProfessionalDocument::where('is_primary_cv', true)
                ->where('id', '!=', $document->id)
                ->update(['is_primary_cv' => false]);

            $document->update([
                'is_primary_cv' => true,
                'status' => 'published',
                'published_at' => $document->published_at ?? now(),
            ]);
        });

        return back()->with('success', 'Document set as primary CV.');
    }

    private function deleteFileIfUnused(string $path, ?int $exceptDocumentId = null): void
    {
        $inUse = ProfessionalDocument::query()
            ->when($exceptDocumentId, fn ($query) => $query->whereKeyNot($exceptDocumentId))
            ->where('file_path', $path)
            ->exists();

        if (! $inUse && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value);

        if ($base === '') {
            $base = 'document';
        }

        $slug = $base;
        $suffix = 2;

        while (
            ProfessionalDocument::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
