<?php

namespace App\Models;

use Database\Factories\EnquiryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Enquiry extends Model
{
    /** @use HasFactory<EnquiryFactory> */
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'in_discussion' => 'In Discussion',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'event_date',
        'event_location',
        'budget',
        'message',
        'status',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function notes(): HasMany
    {
        return $this->hasMany(EnquiryNote::class)->latest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->phone) ?: '';

        return 'https://wa.me/'.$number;
    }

    public static function monthlyCounts(?int $year = null): array
    {
        $year ??= (int) now()->year;
        $driver = DB::getDriverName();
        $month = $driver === 'sqlite'
            ? "cast(strftime('%m', created_at) as integer)"
            : 'MONTH(created_at)';

        $rows = static::query()
            ->selectRaw("{$month} as month, COUNT(*) as total")
            ->whereYear('created_at', $year)
            ->groupByRaw($month)
            ->pluck('total', 'month');

        $counts = [];

        for ($i = 1; $i <= 12; $i++) {
            $counts[$i] = (int) ($rows[$i] ?? 0);
        }

        return $counts;
    }
}
