<?php

namespace App\Models;

use Database\Factories\LearningResourceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $user_id
 * @property int|null $course_id
 * @property int|null $lesson_id
 * @property int|null $course_category_id
 * @property string $title
 * @property string|null $description
 * @property string|null $file_path
 * @property string|null $external_url
 * @property string|null $original_filename
 * @property string|null $file_type
 * @property int|null $file_size
 * @property int $sort_order
 * @property string $status
 */
class LearningResource extends Model
{
    /** @use HasFactory<LearningResourceFactory> */
    use HasFactory;

    protected $table = 'learning_resources';

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'course_category_id',
        'title',
        'description',
        'file_path',
        'external_url',
        'original_filename',
        'file_type',
        'file_size',
        'sort_order',
        'status',
    ];

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<Course, $this> */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** @return BelongsTo<Lesson, $this> */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /** @return BelongsTo<CourseCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }
}
