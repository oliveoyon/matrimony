<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\MessageCounterService;
use App\Services\MembershipPolicyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardMessageController extends Controller
{
    public function index(Request $request, MembershipPolicyService $policy, MessageCounterService $messageCounter): View
    {
        $user = $request->user();
        $conversationSearch = trim($request->string('q')->toString());

        $conversations = $user->conversations()
            ->when($conversationSearch !== '', function ($builder) use ($conversationSearch, $user): void {
                $builder->whereHas('users', function ($q) use ($conversationSearch, $user): void {
                    $q->where('users.id', '!=', $user->id)
                        ->where('users.name', 'like', '%' . $conversationSearch . '%');
                });
            })
            ->with(['users:id,name', 'latestMessage.sender:id,name'])
            ->orderByDesc(
                Message::select('created_at')
                    ->whereColumn('messages.conversation_id', 'conversations.id')
                    ->latest()
                    ->take(1)
            )
            ->get();

        $unreadMap = $messageCounter->unreadCountsMap($user);
        $conversations->each(function ($conversation) use ($unreadMap): void {
            $conversation->unread_count = (int) ($unreadMap[$conversation->id] ?? 0);
        });

        $activeConversation = null;
        $activeMessages = collect();
        $partnerLastReadAt = null;

        $conversationId = (int) $request->integer('conversation');
        if ($conversationId > 0) {
            $activeConversation = $conversations->firstWhere('id', $conversationId);
            if ($activeConversation) {
                abort_unless($policy->canSendMessage($user), 403);
                $activeConversation->load(['users:id,name']);
                $target = $activeConversation->users->firstWhere('id', '!=', $user->id);
                if ($target) {
                    abort_unless($policy->canViewProfile($user, $target), 403);

                    $targetPivot = $activeConversation->users()
                        ->where('users.id', $target->id)
                        ->first();
                    $partnerLastReadAt = $targetPivot?->pivot?->last_read_at;
                }
                $activeMessages = $activeConversation->messages()
                    ->with('sender:id,name')
                    ->latest()
                    ->take(100)
                    ->get()
                    ->reverse()
                    ->values();

                $user->conversations()->updateExistingPivot($activeConversation->id, [
                    'last_read_at' => now(),
                ]);
            }
        }

        $canMessage = $policy->canSendMessage($user);
        $remainingMessageQuota = $policy->remainingMessageQuota($user);
        $unreadMessagesCount = (int) $unreadMap->sum();

        return view('partials.dashboard.messages', compact(
            'conversations',
            'activeConversation',
            'activeMessages',
            'partnerLastReadAt',
            'canMessage',
            'remainingMessageQuota',
            'unreadMessagesCount',
            'conversationSearch'
        ));
    }

    public function poll(Request $request, Conversation $conversation, MembershipPolicyService $policy): JsonResponse
    {
        $user = $request->user();
        $conversation = $user->conversations()
            ->whereKey($conversation->id)
            ->with('users:id,name')
            ->firstOrFail();

        if (! $policy->canSendMessage($user)) {
            return response()->json(['message' => 'Messaging is not allowed for your current plan.'], 403);
        }

        $target = $conversation->users->firstWhere('id', '!=', $user->id);
        if ($target && ! $policy->canViewProfile($user, $target)) {
            return response()->json(['message' => 'You are not allowed to access this conversation.'], 403);
        }

        $sinceId = (int) $request->integer('since_id', 0);
        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->when($sinceId > 0, function ($builder) use ($sinceId): void {
                $builder->where('id', '>', $sinceId);
            })
            ->orderBy('id')
            ->get()
            ->map(function ($message) use ($user): array {
                return [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'is_me' => $message->sender_id === $user->id,
                    'body' => $message->body,
                    'created_at_human' => $message->created_at->format('d M h:i A'),
                    'created_at_iso' => $message->created_at->toISOString(),
                ];
            });

        $targetPivot = $target
            ? $conversation->users()->where('users.id', $target->id)->first()
            : null;

        return response()->json([
            'messages' => $messages,
            'partner_last_read_at' => optional($targetPivot?->pivot?->last_read_at)?->toISOString(),
        ]);
    }

    public function start(Request $request, User $target, MembershipPolicyService $policy): RedirectResponse
    {
        $user = $request->user();

        if ($user->id === $target->id) {
            return back()->withErrors(['message' => 'You cannot message yourself.']);
        }

        if (! $policy->canSendMessage($user)) {
            return back()->withErrors(['message' => 'Your current subscription does not allow messaging.']);
        }

        if (! $policy->canViewProfile($user, $target)) {
            return back()->withErrors(['message' => 'You are not allowed to message this member.']);
        }

        $conversation = Conversation::query()
            ->whereHas('users', fn ($q) => $q->where('users.id', $user->id))
            ->whereHas('users', fn ($q) => $q->where('users.id', $target->id))
            ->withCount('users')
            ->get()
            ->first(function ($item) {
                return (int) $item->users_count === 2;
            });

        if (! $conversation) {
            $conversation = Conversation::create();
            $conversation->users()->attach([$user->id, $target->id]);
        }

        return redirect()->route('dashboard.messages', ['conversation' => $conversation->id]);
    }

    public function send(Request $request, Conversation $conversation, MembershipPolicyService $policy): RedirectResponse
    {
        $user = $request->user();
        $conversation = $user->conversations()
            ->whereKey($conversation->id)
            ->with('users:id,name')
            ->firstOrFail();

        $rawBody = $request->string('body')->toString();
        $body = trim((string) preg_replace('/\s+/', ' ', strip_tags($rawBody)));
        if ($body === '') {
            return back()->withErrors(['message' => 'Message cannot be empty.']);
        }
        if (mb_strlen($body) > 2000) {
            return back()->withErrors(['message' => 'Message is too long.']);
        }

        if (! $policy->canSendMessage($user)) {
            return back()->withErrors(['message' => 'Your current subscription does not allow messaging.']);
        }

        $target = $conversation->users->firstWhere('id', '!=', $user->id);
        if ($target && ! $policy->canViewProfile($user, $target)) {
            return back()->withErrors(['message' => 'You are not allowed to message this member.']);
        }

        $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $body,
        ]);

        $conversation->users()->updateExistingPivot($user->id, ['last_read_at' => now()]);

        return redirect()->route('dashboard.messages', ['conversation' => $conversation->id]);
    }
}
