<?php

namespace App\Models;

use Database\Factories\ProfessionalDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessionalDocument extends Model
{
    /** @use HasFactory<ProfessionalDocumentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'document_type',
        'file_path',
        'original_filename',
        'file_type',
        'file_size',
        'is_primary_cv',
        'is_featured',
        'sort_order',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_primary_cv' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public static function documentTypes(): array
    {
        return [
            'cv' => 'Professional CV',
            'profile' => 'Professional Profile',
            'portfolio_overview' => 'Portfolio Overview',
            'project_documentation' => 'Project Documentation',
            'case_study' => 'Case Study Document',
            'other' => 'Other Professional Document',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopePrimaryCv($query)
    {
        return $query->where('is_primary_cv', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('document_type', $type);
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
