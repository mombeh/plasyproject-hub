<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['service_id', 'name', 'email', 'phone', 'organization', 'subject', 'message', 'preferred_contact_method', 'status'])]
class ServiceEnquiry extends Model
{
    /** @use HasFactory<ServiceEnquiryFactory> */
    use HasFactory;
    /** @var list<string> */
    public const array STATUSES = [
        'new',
        'read',
        'in_progress',
        'replied',
        'closed',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [];
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
