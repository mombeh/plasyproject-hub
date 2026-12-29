<?php

namespace Database\Seeders;

use App\Models\ProfessionalDocument;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfessionalDocumentSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ProfessionalDocument seeder runs empty - documents are uploaded by admin
        // This seeder exists for future use if default documents are needed
    }
}
