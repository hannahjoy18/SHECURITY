<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MailMessage extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starred'         => 'boolean',
            'is_read'         => 'boolean',
            'training'        => 'boolean',
            'date_ms'         => 'integer',
            'snooze_until_ms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Shape used by the inbox JavaScript. */
    public function toClient(): array
    {
        return [
            'id'         => $this->id,
            'folder'     => $this->folder,
            'prev'       => $this->prev_folder,
            'from'       => $this->from_name,
            'fromEmail'  => $this->from_email,
            'to'         => $this->to_email,
            'subject'    => $this->subject,
            'body'       => explode("\n", str_replace(["\r\n", "\r"], "\n", (string) $this->body)),
            'date'       => $this->date_ms,
            'starred'    => (bool) $this->starred,
            'read'       => (bool) $this->is_read,
            'snoozeUntil' => $this->snooze_until_ms ?: null,
            'training'   => (bool) $this->training,
        ];
    }
}