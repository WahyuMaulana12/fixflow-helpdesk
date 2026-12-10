<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'requester_name',
        'requester_email',
        'department_id',
        'category_id',
        'subject',
        'description',
        'attachment',
        'priority',
        'status',
        'assigned_to',
    ];

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->ticket_number)) {
                $year = date('Y');
                $latest = static::whereYear('created_at', $year)->latest('id')->first();
                $nextNumber = $latest ? ((int) substr($latest->ticket_number, -3)) + 1 : 1;
                $ticket->ticket_number = sprintf('HD-%s-%03d', $year, $nextNumber);
            }
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(TicketReply::class);
    }
}
