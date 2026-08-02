<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SENT = 'sent';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    public const ESCALATION_SOFT = 'soft';   // T-7, SMS
    public const ESCALATION_MID = 'mid';     // T-3, WhatsApp
    public const ESCALATION_FINAL = 'final'; // T-0, configurable channel

    protected $fillable = [
        'client_id',
        'type',
        'escalation_step',
        'source',
        'title',
        'event_date',
        'reminder_date',
        'status',
        'sent_at',
        'notes',
    ];

    protected $casts = [
        'event_date' => 'date',
        'reminder_date' => 'date',
        'sent_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
