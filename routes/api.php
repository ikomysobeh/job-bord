<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CandidateController as AdminCandidateController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\InterviewController as CandidateInterviewController;
use App\Http\Controllers\Candidate\ProfileController;
use App\Http\Controllers\Manager\ApplicationController as ManagerApplicationController;
use App\Http\Controllers\Manager\CompanyController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\InterviewController as ManagerInterviewController;
use App\Http\Controllers\Manager\JobController;
use App\Http\Controllers\Manager\ScreeningController;
use App\Http\Controllers\Manager\SubscriptionController;
use App\Http\Controllers\InterviewSignalingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\Public\CompanyController as PublicCompanyController;
use App\Http\Controllers\Public\JobController as PublicJobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ─── M1: Authentication ───────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

// ─── Broadcasting Auth (Sanctum Bearer token) ────────────────────────────────
// Echo sends POST /api/broadcasting/auth with socket_id + channel_name.
// Sanctum validates the Bearer token, then Broadcast::auth checks channel policy.
Route::middleware('auth:sanctum')->post('broadcasting/auth', function (Request $request) {
    return \Illuminate\Support\Facades\Broadcast::auth($request);
});

// ─── M2: Public Job Board ─────────────────────────────────────────────────────
Route::get('jobs', [PublicJobController::class, 'index']);
Route::get('jobs/{job}', [PublicJobController::class, 'show']);
Route::get('companies/{company}/jobs', [PublicCompanyController::class, 'jobs']);

// ─── Subscription Plans (public) ─────────────────────────────────────────────
Route::get('plans', [PlanController::class, 'index']);

// ─── Stripe Webhook (public, raw) ────────────────────────────────────────────
Route::post('webhooks/stripe', [StripeWebhookController::class, 'handle']);

// ─── M3: Candidate ───────────────────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'role:candidate'])->prefix('candidate')->group(function () {
    Route::get('profile', [ProfileController::class, 'show']);
    Route::put('profile', [ProfileController::class, 'update']);
    Route::post('resume', [ProfileController::class, 'uploadResume']);
    Route::get('applications', [CandidateApplicationController::class, 'index']);
    Route::post('applications', [CandidateApplicationController::class, 'store']);
    Route::get('applications/{application}', [CandidateApplicationController::class, 'show']);
    Route::get('interviews/{room}/join', [CandidateInterviewController::class, 'join']);
});

// ─── Notifications (all authenticated users) ──────────────────────────────────
Route::middleware('auth:sanctum')->prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::post('{id}/read', [NotificationController::class, 'markRead']);
    Route::post('read-all', [NotificationController::class, 'markAllRead']);
});

// ─── M4–M8: Manager ──────────────────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'role:manager', 'tenant'])->prefix('manager')->group(function () {
    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Company
    Route::put('company', [CompanyController::class, 'update']);

    // Subscription
    Route::post('subscription/subscribe', [SubscriptionController::class, 'subscribe']);
    Route::get('subscription', [SubscriptionController::class, 'show']);
    Route::post('subscription/cancel', [SubscriptionController::class, 'cancel']);
    Route::get('subscription/portal', [SubscriptionController::class, 'portal']);

    // Jobs
    Route::get('jobs', [JobController::class, 'index']);
    Route::post('jobs', [JobController::class, 'store'])->middleware('subscription:max_active_jobs');
    Route::get('jobs/{job}', [JobController::class, 'show']);
    Route::put('jobs/{job}', [JobController::class, 'update']);
    Route::post('jobs/{job}/publish', [JobController::class, 'publish']);
    Route::post('jobs/{job}/close', [JobController::class, 'close']);
    Route::delete('jobs/{job}', [JobController::class, 'destroy']);

    // Screening Questions
    Route::get('jobs/{job}/questions', [ScreeningController::class, 'indexQuestions']);
    Route::post('jobs/{job}/questions', [ScreeningController::class, 'storeQuestion']);
    Route::put('jobs/{job}/questions/{question}', [ScreeningController::class, 'updateQuestion']);
    Route::delete('jobs/{job}/questions/{question}', [ScreeningController::class, 'destroyQuestion']);

    // Auto-reject rules
    Route::get('jobs/{job}/rules', [ScreeningController::class, 'indexRules']);
    Route::post('jobs/{job}/rules', [ScreeningController::class, 'storeRule'])->middleware('subscription:can_auto_reject');
    Route::delete('jobs/{job}/rules/{rule}', [ScreeningController::class, 'destroyRule']);

    // Applications
    Route::get('applications', [ManagerApplicationController::class, 'index']);
    Route::get('applications/{application}', [ManagerApplicationController::class, 'show']);
    Route::put('applications/{application}/status', [ManagerApplicationController::class, 'updateStatus']);
    Route::post('applications/{application}/interview-questions', [ManagerApplicationController::class, 'generateInterviewQuestions']);

    // Interviews
    Route::get('interviews', [ManagerInterviewController::class, 'index']);
    Route::post('interviews/schedule', [ManagerInterviewController::class, 'schedule'])
        ->middleware('feature:can_scheduled_interview');
    Route::post('interviews/instant', [ManagerInterviewController::class, 'instant'])
        ->middleware('feature:can_instant_interview');
    Route::get('interviews/{room}/join', [ManagerInterviewController::class, 'join']);
    Route::post('interviews/{room}/end', [ManagerInterviewController::class, 'end']);
});

// ─── M10: Super Admin ─────────────────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'role:super_admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard']);
    Route::get('companies', [AdminController::class, 'listCompanies']);
    Route::put('companies/{company}/status', [AdminController::class, 'updateCompanyStatus']);
    Route::post('companies/{company}/impersonate', [ImpersonationController::class, 'impersonate']);
    Route::get('candidates', [AdminCandidateController::class, 'index']);
    Route::get('jobs', [AdminJobController::class, 'index']);
    Route::get('audit-logs', [AuditLogController::class, 'index']);
    Route::get('plans', [AdminPlanController::class, 'index']);
    Route::put('plans/{plan}', [AdminPlanController::class, 'update']);
});

// ─── WebRTC Signaling (any authenticated participant) ─────────────────────────
Route::middleware('auth:sanctum')
    ->post('interviews/{room}/signal', [InterviewSignalingController::class, 'signal']);

