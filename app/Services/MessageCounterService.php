<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MessageCounterService
{
    public function unreadCountsMap(User $user): Collection
    {
        return DB::table('messages')
            ->join('conversation_user', function ($join) use ($user): void {
                $join->on('messages.conversation_id', '=', 'conversation_user.conversation_id')
                    ->where('conversation_user.user_id', '=', $user->id);
            })
            ->where('messages.sender_id', '!=', $user->id)
            ->where(function ($query): void {
                $query->whereNull('conversation_user.last_read_at')
                    ->orWhereColumn('messages.created_at', '>', 'conversation_user.last_read_at');
            })
            ->groupBy('messages.conversation_id')
            ->selectRaw('messages.conversation_id, COUNT(*) as unread_count')
            ->pluck('unread_count', 'messages.conversation_id');
    }

    public function unreadTotal(User $user): int
    {
        return (int) $this->unreadCountsMap($user)->sum();
    }
}
