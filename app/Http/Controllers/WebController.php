<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\Feature;
use App\Models\IgnoredMember;
use App\Models\MemberProfile;
use App\Models\MembershipPayment;
use App\Models\Message;
use App\Models\ProfileView;
use App\Models\Shortlist;
use App\Models\SuccessStory;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\MessageCounterService;
use App\Services\MembershipPolicyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebController extends Controller
{
    public function index(Request $request, MembershipPolicyService $policy): View
    {
        $viewer = $request->user();
        $features = Feature::orderBy('price')->get();
        $latestPosts = BlogPost::with('category')
            ->published()
            ->latest('published_at')
            ->take(4)
            ->get();
        $latestSuccessStories = SuccessStory::published()
            ->latest('published_at')
            ->take(12)
            ->get();
        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(8)
            ->get();
        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->take(10)
            ->get();
        $featuredMembers = $policy->visibleMembersQuery($viewer)
            ->with(['profile', 'presentAddress', 'physical', 'feature'])
            ->latest()
            ->take(8)
            ->get();
        $canMessage = $viewer ? $policy->canSendMessage($viewer) : false;
        $canSendInterest = $viewer ? $policy->canSendInterest($viewer) : false;
        $shortlistedUserIds = $viewer
            ? $viewer->shortlists()->pluck('target_user_id')->all()
            : [];
        $ignoredUserIds = $viewer
            ? $viewer->ignoredMembers()->pluck('target_user_id')->all()
            : [];
        $religions = MemberProfile::query()
            ->whereNotNull('religion')
            ->where('religion', '!=', '')
            ->distinct()
            ->orderBy('religion')
            ->pluck('religion');

        return view('web.home', compact(
            'features',
            'featuredMembers',
            'religions',
            'latestPosts',
            'latestSuccessStories',
            'testimonials',
            'faqs',
            'canMessage',
            'canSendInterest',
            'shortlistedUserIds',
            'ignoredUserIds'
        ));
    }

    public function member(Request $request, MembershipPolicyService $policy): View
    {
        $viewer = $request->user();
        $members = $policy->visibleMembersQuery($request->user())
            ->with(['profile', 'presentAddress', 'physical', 'feature'])
            ->when($request->filled('looking_for'), function ($builder) use ($request): void {
                $builder->where('looking_for', $request->string('looking_for'));
            })
            ->when($request->filled('religion'), function ($builder) use ($request): void {
                $builder->whereHas('profile', function ($profileQuery) use ($request): void {
                    $profileQuery->where('religion', $request->string('religion'));
                });
            })
            ->when($request->filled('age_from'), function ($builder) use ($request): void {
                $ageFrom = (int) $request->input('age_from');
                if ($ageFrom > 0) {
                    $maxDob = Carbon::now()->subYears($ageFrom)->toDateString();
                    $builder->whereHas('profile', function ($profileQuery) use ($maxDob): void {
                        $profileQuery->whereDate('date_of_birth', '<=', $maxDob);
                    });
                }
            })
            ->when($request->filled('age_to'), function ($builder) use ($request): void {
                $ageTo = (int) $request->input('age_to');
                if ($ageTo > 0) {
                    $minDob = Carbon::now()->subYears($ageTo + 1)->addDay()->toDateString();
                    $builder->whereHas('profile', function ($profileQuery) use ($minDob): void {
                        $profileQuery->whereDate('date_of_birth', '>=', $minDob);
                    });
                }
            })
            ->paginate(12)
            ->withQueryString();

        $canMessage = $viewer ? $policy->canSendMessage($viewer) : false;
        $canSendInterest = $viewer ? $policy->canSendInterest($viewer) : false;
        $shortlistedUserIds = $viewer
            ? $viewer->shortlists()->pluck('target_user_id')->all()
            : [];
        $ignoredUserIds = $viewer
            ? $viewer->ignoredMembers()->pluck('target_user_id')->all()
            : [];
        $religions = MemberProfile::query()
            ->whereNotNull('religion')
            ->where('religion', '!=', '')
            ->distinct()
            ->orderBy('religion')
            ->pluck('religion');

        return view('web.member', compact(
            'members',
            'canMessage',
            'canSendInterest',
            'shortlistedUserIds',
            'ignoredUserIds',
            'religions'
        ));
    }

    public function profile(Request $request, User $user, MembershipPolicyService $policy): View
    {
        $viewer = $request->user();
        abort_unless($policy->canViewProfile($viewer, $user), 403);

        $user->load([
            'profile',
            'presentAddress',
            'permanentAddress',
            'educations',
            'careers',
            'family',
            'physical',
            'partnerExpectation',
            'feature',
        ]);

        $canMessage = $policy->canSendMessage($viewer);
        $canSendInterest = $policy->canSendInterest($viewer);
        $isShortlisted = false;
        $isIgnored = false;

        if ($viewer && $viewer->id !== $user->id) {
            $isShortlisted = Shortlist::where('user_id', $viewer->id)
                ->where('target_user_id', $user->id)
                ->exists();

            $isIgnored = IgnoredMember::where('user_id', $viewer->id)
                ->where('target_user_id', $user->id)
                ->exists();

            $alreadyViewedToday = ProfileView::where('viewer_user_id', $viewer->id)
                ->where('viewed_user_id', $user->id)
                ->whereDate('created_at', today())
                ->exists();

            if (! $alreadyViewedToday) {
                ProfileView::create([
                    'viewer_user_id' => $viewer->id,
                    'viewed_user_id' => $user->id,
                ]);
            }
        }

        return view('web.profile', [
            'member' => $user,
            'canMessage' => $canMessage,
            'canSendInterest' => $canSendInterest,
            'isShortlisted' => $isShortlisted,
            'isIgnored' => $isIgnored,
        ]);
    }

    public function success(): View
    {
        $stories = SuccessStory::published()
            ->latest('published_at')
            ->paginate(12);

        return view('web.stories', compact('stories'));
    }

    public function successShow(string $slug): View
    {
        $story = SuccessStory::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $recentStories = SuccessStory::published()
            ->where('id', '!=', $story->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        $readTime = max(1, (int) ceil(str_word_count(strip_tags($story->content)) / 200));

        return view('web.story_detail', compact('story', 'recentStories', 'readTime'));
    }

    public function dash(Request $request, MembershipPolicyService $policy, MessageCounterService $messageCounter)
    {
        $user = $request->user();

        $newMatches = $policy->visibleMembersQuery($user)->count();
        $messagesCount = $messageCounter->unreadTotal($user);
        $profileViews = ProfileView::where('viewed_user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();
        $favorites = Shortlist::where('user_id', $user->id)->count();

        $suggestedMatches = $policy->visibleMembersQuery($user)
            ->with(['profile', 'presentAddress'])
            ->latest()
            ->take(4)
            ->get();
        $shortlistedUserIds = $user->shortlists()->pluck('target_user_id')->all();
        $latestPayment = $user->membershipPayments()->with('feature')->latest()->first();
        $canMessage = $policy->canSendMessage($user);

        $conversationIds = $user->conversations()->pluck('conversations.id');
        $messageActivities = Message::query()
            ->with('sender:id,name')
            ->whereIn('conversation_id', $conversationIds)
            ->where('sender_id', '!=', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Message $message): array {
                return [
                    'text' => 'New message from ' . ($message->sender->name ?? 'Member'),
                    'time' => $message->created_at->diffForHumans(),
                    'ts' => $message->created_at->timestamp,
                ];
            });

        $paymentActivities = $user->membershipPayments()
            ->with('feature')
            ->latest()
            ->take(4)
            ->get()
            ->map(function (MembershipPayment $payment): array {
                $status = ucfirst($payment->status);
                $plan = $payment->feature->name ?? 'Plan';

                return [
                    'text' => "Payment {$status} ({$plan})",
                    'time' => $payment->updated_at->diffForHumans(),
                    'ts' => $payment->updated_at->timestamp,
                ];
            });

        $recentActivity = $messageActivities
            ->concat($paymentActivities)
            ->sortByDesc('ts')
            ->take(8)
            ->map(fn ($item) => ['text' => $item['text'], 'time' => $item['time']])
            ->values()
            ->all();

        return view('partials.dashboard.dashboard', compact(
        // return view('web.dashboard', compact(
            'newMatches',
            'messagesCount',
            'profileViews',
            'favorites',
            'recentActivity',
            'suggestedMatches',
            'shortlistedUserIds',
            'latestPayment',
            'canMessage'
        ));
    }

    public function packages()
    {
        $features = Feature::orderBy('price')->get();

        return view('web.packages', compact('features'));
    }

    public function subscribe(Request $request)
    {
        $features = Feature::orderBy('price')->get();
        $selectedFeatureId = (int) $request->query('feature_id', 0);
        $selectedFeature = $features->firstWhere('id', $selectedFeatureId);
        $payments = $request->user()
            ->membershipPayments()
            ->with('feature')
            ->latest()
            ->take(10)
            ->get();

        return view('web.subscribe', compact('features', 'selectedFeature', 'payments'));
    }

    public function submitSubscription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'feature_id' => ['required', 'exists:features,id'],
            'payment_method' => ['required', 'string', 'max:30'],
            'payment_number' => ['required', 'string', 'max:30'],
            'transaction_id' => ['required', 'string', 'max:120', 'unique:membership_payments,transaction_id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_slip' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $feature = Feature::findOrFail((int) $validated['feature_id']);
        if ((float) $validated['amount'] < (float) $feature->price) {
            return back()->withErrors([
                'amount' => 'Entered amount cannot be less than selected plan price.',
            ])->withInput();
        }

        $proofPath = null;
        if ($request->hasFile('payment_slip')) {
            $proofPath = $request->file('payment_slip')->store('membership-payments', 'public');
        }

        MembershipPayment::create([
            'user_id' => $request->user()->id,
            'feature_id' => $feature->id,
            'payment_method' => $validated['payment_method'],
            'payment_number' => $validated['payment_number'],
            'transaction_id' => $validated['transaction_id'],
            'amount' => $validated['amount'],
            'proof_path' => $proofPath,
            'status' => 'pending',
            'source' => 'subscribe',
        ]);

        return redirect()->route('subscribe')->with('success', 'Payment submitted successfully. Please wait for admin approval.');
    }

    public function dashboardSubscription(): View
    {
        $features = Feature::orderBy('price')->get();
        $payments = auth()->user()
            ->membershipPayments()
            ->with('feature')
            ->latest()
            ->paginate(10);

        return view('partials.dashboard.subscription', compact('features', 'payments'));
    }

    public function contact()
    {
        return view('web.contact');
    }

    public function blogs(Request $request): View
    {
        $query = BlogPost::with(['category', 'tags'])->published()->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($builder) use ($request): void {
                $builder->where('slug', $request->string('category'));
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($builder) use ($request): void {
                $builder->where('slug', $request->string('tag'));
            });
        }

        if ($request->filled('q')) {
            $term = $request->string('q');
            $query->where(function ($builder) use ($term): void {
                $builder->where('title', 'like', '%' . $term . '%')
                    ->orWhere('excerpt', 'like', '%' . $term . '%')
                    ->orWhere('content', 'like', '%' . $term . '%');
            });
        }

        $posts = $query->paginate(8)->withQueryString();
        $categories = BlogCategory::withCount('posts')->orderBy('name')->get();
        $tags = BlogTag::withCount('posts')->orderBy('name')->get();
        $recentPosts = BlogPost::with('category')->published()->latest('published_at')->take(5)->get();

        return view('web.blog-list', compact('posts', 'categories', 'tags', 'recentPosts'));
    }

    public function blogShow(string $slug): View
    {
        $post = BlogPost::with(['category', 'tags'])->published()->where('slug', $slug)->firstOrFail();
        $categories = BlogCategory::withCount('posts')->orderBy('name')->get();
        $tags = BlogTag::withCount('posts')->orderBy('name')->get();
        $recentPosts = BlogPost::with('category')
            ->published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(5)
            ->get();
        $readTime = max(1, (int) ceil(str_word_count(strip_tags($post->content)) / 200));

        return view('web.blog-details', compact('post', 'categories', 'tags', 'recentPosts', 'readTime'));
    }

    public function blogsDetails(): RedirectResponse
    {
        $latestPost = BlogPost::published()->latest('published_at')->first();

        if (! $latestPost) {
            return redirect()->route('blogs');
        }

        return redirect()->route('blog.show', $latestPost->slug);
    }

    public function about()
    {
        return view('web.about');
    }
}
