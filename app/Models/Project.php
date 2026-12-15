<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string|null $description
 * @property string|null $featured_image
 * @property array<int, string>|null $gallery
 * @property string|null $category
 * @property array<int, string>|null $technologies
 * @property string|null $problem
 * @property string|null $objectives
 * @property string|null $approach
 * @property string|null $responsibilities
 * @property string|null $results
 * @property string|null $lessons_learned
 * @property string|null $live_url
 * @property string|null $github_url
 * @property string|null $external_url
 * @property string $status
 * @property bool $is_featured
 * @property Carbon|null $published_at
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'description',
        'featured_image',
        'gallery',
        'category',
        'technologies',
        'problem',
        'objectives',
        'approach',
        'responsibilities',
        'results',
        'lessons_learned',
        'live_url',
        'github_url',
        'external_url',
        'status',
        'is_featured',
        'published_at',
    ];

    protected $appends = [
        'featured_image_url',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function featuredImageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->featured_image) {
                return null;
            }

            if (Str::startsWith($this->featured_image, ['http://', 'https://', '/'])) {
                return $this->featured_image;
            }

            return asset('storage/'.$this->featured_image);
        });
    }
}
