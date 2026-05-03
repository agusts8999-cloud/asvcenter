<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

final class ActivityLogService
{
    public function recent(int $limit = 60): Collection
    {
        return ActivityLog::query()
            ->with('user')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array<string, mixed>  $properties
     */
    public function log(?int $userId, string $action, ?string $description = null, array $properties = []): void
    {
        try {
            $req = request();
            ActivityLog::query()->create([
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'properties' => $properties === [] ? null : $properties,
                'subject_type' => null,
                'subject_id' => null,
                'ip_address' => $req?->ip(),
                'user_agent' => $req?->userAgent() ? Str::limit((string) $req->userAgent(), 2000) : null,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
