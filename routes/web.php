<?php

use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactQueryController;
use App\Http\Controllers\DashboardShortlistController;
use App\Http\Controllers\DashboardMemberToolsController;
use App\Http\Controllers\DashboardExtrasController;
use App\Http\Controllers\DashboardProfileSettingsController;
use App\Http\Controllers\DashboardMessageController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ContactQueryController as AdminContactQueryController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\GalleryModerationController;
use App\Http\Controllers\Admin\MembershipManagementController;
use App\Http\Controllers\Admin\MembershipPaymentController;
use App\Http\Controllers\Admin\SuccessStoryController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;


Route::get('/', [WebController::class, 'index'])->name('web.home');
Route::get('/members', [WebController::class, 'member'])->name('members');
Route::get('/profiles', [WebController::class, 'member'])->name('profiles');
Route::get('/profiles/{user}', [WebController::class, 'profile'])->name('profiles.show');
Route::get('/success-stories', [WebController::class,'success'])->name('success');
Route::get('/success-story/{slug}', [WebController::class,'successShow'])->name('success.show');
Route::get('/packages', [WebController::class,'packages'])->name('packages');
Route::redirect('/features', '/packages', 301);
Route::get('/subscribe', [WebController::class,'subscribe'])->middleware('auth')->name('subscribe');
Route::post('/subscribe', [WebController::class,'submitSubscription'])->middleware('auth')->name('subscribe.store');
Route::get('/contact', [WebController::class,'contact'])->name('contact');
Route::post('/contact', [ContactQueryController::class, 'store'])->name('contact.query.store');
Route::get('/blogs', [WebController::class,'blogs'])->name('blogs');
Route::get('/blog/{slug}', [WebController::class, 'blogShow'])->name('blog.show');
Route::get('/blog-details', [WebController::class,'blogsDetails'])->name('blogsDetails');
Route::get('/about', [WebController::class,'about'])->name('about');
// Route::get('/dashboard', [WebController::class,'dash'])->name('dash');

Route::prefix('register')->name('register.')->group(function () {
    Route::get('step1', [RegisterController::class, 'step1'])->name('step1');
    Route::post('step1', [RegisterController::class, 'saveStep1'])->name('saveStep1');

    Route::get('step2', [RegisterController::class, 'step2'])->name('step2');
    Route::post('step2', [RegisterController::class, 'saveStep2'])->name('saveStep2');

    Route::get('step3', [RegisterController::class, 'step3'])->name('step3');
    Route::post('step3', [RegisterController::class, 'saveStep3'])->name('saveStep3');

    Route::get('step4', [RegisterController::class, 'step4'])->name('step4');
    Route::post('step4', [RegisterController::class, 'saveStep4'])->name('saveStep4');
});

Route::get('/member-login', [MemberAuthController::class, 'showLoginForm'])->name('member-login.form');
Route::post('/member-login', [MemberAuthController::class, 'login'])->name('member-login');
Route::post('/member-logout', [MemberAuthController::class, 'logout'])->name('member-logout');



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [WebController::class, 'dash'])->name('dash');
    // Route::get('/dashboard', [WebController::class, 'dash'])->name('dashboard');
    Route::get('/dashboard/subscription', [WebController::class, 'dashboardSubscription'])->name('dashboard.subscription');
    Route::get('/dashboard/shortlist', [DashboardShortlistController::class, 'index'])->name('dashboard.shortlist');
    Route::get('/dashboard/shortlisted-by', [DashboardShortlistController::class, 'shortlistedMe'])->name('dashboard.shortlisted-by');
    Route::get('/dashboard/profile-views', [DashboardShortlistController::class, 'profileViews'])->name('dashboard.profile-views');
    Route::post('/dashboard/shortlist/{user}/toggle', [DashboardShortlistController::class, 'toggle'])->name('dashboard.shortlist.toggle');
    Route::get('/dashboard/my-interests', [DashboardMemberToolsController::class, 'myInterests'])->name('dashboard.interests.sent');
    Route::get('/dashboard/interest-requests', [DashboardMemberToolsController::class, 'interestRequests'])->name('dashboard.interests.received');
    Route::post('/dashboard/interests/{user}/send', [DashboardMemberToolsController::class, 'sendInterest'])->name('dashboard.interests.send');
    Route::post('/dashboard/interests/{interest}/respond', [DashboardMemberToolsController::class, 'respondInterest'])->name('dashboard.interests.respond');
    Route::get('/dashboard/ignored-list', [DashboardMemberToolsController::class, 'ignoredList'])->name('dashboard.ignored.index');
    Route::post('/dashboard/ignored-list/{user}/toggle', [DashboardMemberToolsController::class, 'toggleIgnore'])->name('dashboard.ignored.toggle');
    Route::get('/dashboard/change-password', [DashboardMemberToolsController::class, 'editPassword'])->name('dashboard.password.edit');
    Route::put('/dashboard/change-password', [DashboardMemberToolsController::class, 'updatePassword'])->name('dashboard.password.update');
    Route::get('/dashboard/gallery', [DashboardExtrasController::class, 'gallery'])->name('dashboard.gallery');
    Route::post('/dashboard/gallery', [DashboardExtrasController::class, 'storeGallery'])->name('dashboard.gallery.store');
    Route::delete('/dashboard/gallery/{image}', [DashboardExtrasController::class, 'deleteGallery'])->name('dashboard.gallery.delete');
    Route::get('/dashboard/support-tickets', [DashboardExtrasController::class, 'tickets'])->name('dashboard.tickets');
    Route::post('/dashboard/support-tickets', [DashboardExtrasController::class, 'storeTicket'])->name('dashboard.tickets.store');
    Route::get('/dashboard/profile-settings', [DashboardProfileSettingsController::class, 'edit'])->name('dashboard.settings.edit');
    Route::put('/dashboard/profile-settings', [DashboardProfileSettingsController::class, 'update'])->name('dashboard.settings.update');
    Route::get('/dashboard/messages', [DashboardMessageController::class, 'index'])->name('dashboard.messages');
    Route::get('/dashboard/messages/start/{user}', [DashboardMessageController::class, 'start'])->middleware('throttle:20,1')->name('dashboard.messages.start');
    Route::get('/dashboard/messages/{conversation}/poll', [DashboardMessageController::class, 'poll'])->middleware('throttle:60,1')->name('dashboard.messages.poll');
    Route::post('/dashboard/messages/{conversation}/send', [DashboardMessageController::class, 'send'])->middleware('throttle:30,1')->name('dashboard.messages.send');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/features', [FeatureController::class, 'index'])->name('features.index');
        Route::post('/features', [FeatureController::class, 'store'])->name('features.store');
        Route::put('/features/{feature}', [FeatureController::class, 'update'])->name('features.update');
        Route::delete('/features/{feature}', [FeatureController::class, 'destroy'])->name('features.destroy');

        Route::get('/general-settings', [GeneralSettingController::class, 'edit'])->name('general-settings.edit');
        Route::put('/general-settings', [GeneralSettingController::class, 'update'])->name('general-settings.update');
        Route::get('/membership-payments', [MembershipPaymentController::class, 'index'])->name('membership-payments.index');
        Route::post('/membership-payments/{membershipPayment}/approve', [MembershipPaymentController::class, 'approve'])->name('membership-payments.approve');
        Route::post('/membership-payments/{membershipPayment}/reject', [MembershipPaymentController::class, 'reject'])->name('membership-payments.reject');
        Route::get('/membership-management', [MembershipManagementController::class, 'index'])->name('membership-management.index');
        Route::get('/membership-management/export-csv', [MembershipManagementController::class, 'exportCsv'])->name('membership-management.export-csv');
        Route::post('/membership-management/bulk-update', [MembershipManagementController::class, 'bulkUpdate'])->name('membership-management.bulk-update');
        Route::post('/membership-management/{user}/change-plan', [MembershipManagementController::class, 'changePlan'])->name('membership-management.change-plan');
        Route::post('/membership-management/{user}/extend', [MembershipManagementController::class, 'extend'])->name('membership-management.extend');
        Route::post('/membership-management/{user}/cancel', [MembershipManagementController::class, 'cancel'])->name('membership-management.cancel');

        Route::get('/contact-queries', [AdminContactQueryController::class, 'index'])->name('contact-queries.index');
        Route::patch('/contact-queries/{contactQuery}/read', [AdminContactQueryController::class, 'markRead'])->name('contact-queries.read');
        Route::get('/support-tickets', [SupportTicketController::class, 'index'])->name('support-tickets.index');
        Route::post('/support-tickets/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');
        Route::post('/support-tickets/{ticket}/status', [SupportTicketController::class, 'setStatus'])->name('support-tickets.status');
        Route::get('/gallery-moderation', [GalleryModerationController::class, 'index'])->name('gallery-moderation.index');
        Route::post('/gallery-moderation/{image}/approve', [GalleryModerationController::class, 'approve'])->name('gallery-moderation.approve');
        Route::post('/gallery-moderation/{image}/reject', [GalleryModerationController::class, 'reject'])->name('gallery-moderation.reject');

        Route::post('/blog-posts/editor-image', [BlogPostController::class, 'uploadEditorImage'])->name('blog-posts.editor-image');
        Route::post('/success-stories/editor-image', [SuccessStoryController::class, 'uploadEditorImage'])->name('success-stories.editor-image');
        Route::resource('success-stories', SuccessStoryController::class)->except('show');
        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::resource('faqs', FaqController::class)->except('show');
        Route::resource('blog-categories', BlogCategoryController::class)->except('show');
        Route::resource('blog-tags', BlogTagController::class)->except('show');
        Route::resource('blog-posts', BlogPostController::class)->except('show');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});


require __DIR__.'/auth.php';
