<?php

namespace App\Models;

use App\Support\Site;
use Database\Factories\TestimonialFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    /** @use HasFactory<TestimonialFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_name',
        'client_photo',
        'review',
        'event_type',
        'rating',
        'is_sample',
        'is_approved',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_sample' => 'boolean',
            'is_approved' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function photoUrl(): ?string
    {
        return $this->client_photo
            ? app(Site::class)->asset($this->client_photo)
            : null;
    }
}
