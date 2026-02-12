<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'subject',
        'body',
        'status',
        'manager_response_at',
    ];

    protected $casts = [
        'status' => TicketStatus::class,
        'manager_response_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function scopeCreatedToday(Builder $query): Builder
    {
        $start = Carbon::now()->startOfDay();
        $end = Carbon::now()->endOfDay();

        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function scopeCreatedThisWeek(Builder $query): Builder
    {
        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function scopeCreatedThisMonth(Builder $query): Builder
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        return $query->whereBetween('created_at', [$start, $end]);
    }
}
