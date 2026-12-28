<?php

use App\Models\ProfessionalDocument;
use App\Models\User;

test('debug publish persistence', function () {
    $admin = User::factory()->admin()->create();
    $document = ProfessionalDocument::factory()->create([
        'user_id' => $admin->id,
        'document_type' => 'cv',
        'status' => 'draft',
    ]);

    $debug = [];
    $debug[] = ['before', $document->id, $document->status];

    $response = $this->actingAs($admin)
        ->post("/dashboard/documents/{$document->id}/publish");

    $debug[] = ['response', $response->status()];
    $debug[] = ['content', (string) $response->getContent()];
    $debug[] = ['session success', $response->getSession()->get('success')];
    $debug[] = ['after in-memory', $document->status];
    $debug[] = ['after fresh', $document->fresh()->status];
    $debug[] = ['db direct', \Illuminate\Support\Facades\DB::table('professional_documents')->where('id', $document->id)->value('status')];

    $document->update(['status' => 'published']);
    $debug[] = ['direct update in-memory', $document->status];
    $debug[] = ['direct update fresh', $document->fresh()->status];
    $debug[] = ['direct update db', \Illuminate\Support\Facades\DB::table('professional_documents')->where('id', $document->id)->value('status')];

    file_put_contents('/tmp/kilo/debug.log', print_r($debug, true));
});
