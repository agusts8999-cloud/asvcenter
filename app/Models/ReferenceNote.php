<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferenceNote extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'source',
    ];

    protected static function booted(): void
    {
        static::created(function (ReferenceNote $note): void {
            if (blank($note->title)) {
                $note->updateQuietly([
                    'title' => __('references.auto_title', ['id' => $note->id]),
                ]);
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pdfFileName(): string
    {
        $base = $this->title ? (string) preg_replace('/[^a-zA-Z0-9._-]+/u', '-', $this->title) : 'reference';
        $base = trim((string) $base, '-');

        if ($base === '') {
            $base = 'reference';
        }

        return $base.'-'.$this->id.'.pdf';
    }
}
