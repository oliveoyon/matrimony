<?php

namespace App\Services;

use App\Models\Interest;
use App\Models\MemberGalleryImage;
use App\Models\Message;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class MembershipPolicyService
{
    public const FREE_FEATURE_ID = 1;

    public function freeFeatureId(): int
    {
        return self::FREE_FEATURE_ID;
    }

    public function isEffectiveFree(?User $user): bool
    {
        if (! $user) {
            return true;
        }

        if (empty($user->feature_id)) {
            return true;
        }

        if ((int) $user->feature_id === self::FREE_FEATURE_ID) {
            return true;
        }

        return ! $user->hasActiveMembership();
    }

    public function canViewProfile(?User $viewer, User $target): bool
    {
        if (! $viewer) {
            return true;
        }

        if ($viewer->id === $target->id) {
            return true;
        }

        if (! $this->isEffectiveFree($viewer)) {
            return true;
        }

        return $this->isEffectiveFree($target);
    }

    public function canSendMessage(?User $sender): bool
    {
        if (! $sender) {
            return false;
        }

        $remaining = $this->remainingMessageQuota($sender);
        if (is_null($remaining)) {
            return true;
        }

        return $remaining > 0;
    }

    public function canSendInterest(?User $sender): bool
    {
        if (! $sender) {
            return false;
        }

        $remaining = $this->remainingInterestQuota($sender);
        if (is_null($remaining)) {
            return true;
        }

        return $remaining > 0;
    }

    public function remainingInterestQuota(?User $sender): ?int
    {
        if (! $sender || $this->isEffectiveFree($sender)) {
            return 0;
        }

        $feature = $sender->feature;
        if (! $feature) {
            return 0;
        }

        if (is_null($feature->interest_limit)) {
            return null;
        }

        $limit = max(0, (int) $feature->interest_limit);
        if ($limit === 0) {
            return 0;
        }

        $sent = Interest::query()
            ->where('sender_id', $sender->id)
            ->when($this->messageWindowStart($sender), function ($builder, $start): void {
                $builder->where('created_at', '>=', $start);
            })
            ->count();

        return max(0, $limit - $sent);
    }

    public function galleryLimit(?User $user): ?int
    {
        if (! $user) {
            return 0;
        }

        if ($this->isEffectiveFree($user)) {
            if ((int) ($user->feature_id ?? self::FREE_FEATURE_ID) === self::FREE_FEATURE_ID && $user->feature) {
                return is_null($user->feature->gallery_limit) ? 1 : max(0, (int) $user->feature->gallery_limit);
            }

            return 1;
        }

        $feature = $user->feature;
        if (! $feature) {
            return 0;
        }

        if (is_null($feature->gallery_limit)) {
            return 6;
        }

        return max(0, (int) $feature->gallery_limit);
    }

    public function remainingGallerySlots(?User $user): ?int
    {
        $limit = $this->galleryLimit($user);
        if (is_null($limit)) {
            return null;
        }

        $count = MemberGalleryImage::query()
            ->where('user_id', $user?->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        return max(0, $limit - $count);
    }

    public function remainingMessageQuota(?User $sender): ?int
    {
        if (! $sender || $this->isEffectiveFree($sender)) {
            return 0;
        }

        $feature = $sender->feature;
        if (! $feature) {
            return 0;
        }

        if (is_null($feature->message_limit)) {
            return null;
        }

        $limit = max(0, (int) $feature->message_limit);
        if ($limit === 0) {
            return 0;
        }

        $sent = Message::query()
            ->where('sender_id', $sender->id)
            ->when($this->messageWindowStart($sender), function ($builder, $start): void {
                $builder->where('created_at', '>=', $start);
            })
            ->count();

        return max(0, $limit - $sent);
    }

    public function visibleMembersQuery(?User $viewer): Builder
    {
        $query = User::query()
            ->where('role', 'member')
            ->where('status', true);

        if (! $viewer) {
            return $query;
        }

        $query->where('id', '!=', $viewer->id);

        if (! $this->isEffectiveFree($viewer)) {
            return $query;
        }

        return $query->where(function ($builder): void {
            $builder->where('feature_id', self::FREE_FEATURE_ID)
                ->orWhereNull('feature_id')
                ->orWhere(function ($expired): void {
                    $expired->whereNotNull('membership_expired_at')
                        ->where('membership_expired_at', '<=', now());
                });
        });
    }

    private function messageWindowStart(User $sender): ?Carbon
    {
        $feature = $sender->feature;
        if (! $feature || ! $sender->membership_expired_at || empty($feature->duration_days)) {
            return null;
        }

        return $sender->membership_expired_at->copy()->subDays((int) $feature->duration_days);
    }
}
