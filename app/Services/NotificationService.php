<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function list(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = $user->notifications();

        if (!empty($filters['unread_only'])) {
            $query->whereNull('read_at');
        }

        return $query->paginate(20);
    }

    public function markRead(User $user, string $notificationId): void
    {
        $user->notifications()->where('id', $notificationId)->update(['read_at' => now()]);
    }

    public function markAllRead(User $user): void
    {
        $user->unreadNotifications()->update(['read_at' => now()]);
    }
}
