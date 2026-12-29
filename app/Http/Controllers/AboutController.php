<?php

namespace App\Http\Controllers;

use App\Models\ProfessionalDocument;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('About', [
            'primaryCv' => ProfessionalDocument::query()
                ->published()
                ->primaryCv()
                ->first([
                    'id',
                    'title',
                    'slug',
                    'original_filename',
                    'file_type',
                    'file_size',
                ]),
        ]);
    }
}
