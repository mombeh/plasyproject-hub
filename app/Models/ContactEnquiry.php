<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $category
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property Carbon|null $emailed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'category', 'subject', 'message', 'status', 'emailed_at'])]
class ContactEnquiry extends Model
{
    /** @var list<string> */
    public const array CATEGORIES = [
        'Job Opportunity',
        'Consulting',
        'Training',
        'Mentorship',
    ];

    /** @var list<string> */
    public const array STATUSES = [
        'new',
        'pending',
        'reviewed',
        'resolved',
        'read',
        'replied',
        'archived',
    ];

    /**
     * Mirror the column default so a freshly created enquiry reports its status.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'new',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'emailed_at' => 'datetime',
        ];
    }
}
