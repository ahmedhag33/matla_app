<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\CheckForMaintenanceMode::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];


    /**
     * The application's route middleware groups.
     *
     * @var array
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // \Illuminate\Session\Middleware\AuthenticateSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            'throttle:60,1',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'localize' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
        'localizationRedirect' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        'localeCookieRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
        'localeViewPath' => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,
        'redirectToSoon' => \App\Http\Middleware\RedirectToSoonPage::class,
        // client middleware
        'userAuthCheck' => \App\Http\Middleware\Client\UserAuthCheck::class,
        'checkEmailVerfiy' => \App\Http\Middleware\Client\CheckEmailVerfiy::class,
        'redirctedIfVerfiy' => \App\Http\Middleware\Client\RedirctedIfVerfiy::class,
        'checkUserISVerify' => \App\Http\Middleware\Client\CheckUserISVerify::class,
        'auth.api.user' => \App\Http\Middleware\Api\AuthApiUser::class,
        'api.user.email.is.not.verify' => \App\Http\Middleware\Api\UserEmailIsNotVerify::class,
        // admin middleware
        'checkAdminIsAuthticate' => \App\Http\Middleware\DashBoard\CheckAdminIsAuthticate::class,
        'adminIsAuthticate' => \App\Http\Middleware\DashBoard\AdminIsAuthticate::class,
        'adminPasswordIsNotChange' => \App\Http\Middleware\DashBoard\AdminPasswordIsNotChange::class,
        'adminPasswordIsChange' => \App\Http\Middleware\DashBoard\AdminPasswordIsChange::class,
        // workspace middleware
        'member-not-authenticate' => \App\Http\Middleware\Workspace\MemberNotAuthenticate::class,
        'member-is-authenticate' => \App\Http\Middleware\Workspace\MemberIsAuthenticate::class,
        'member-is-not-verfiy' => \App\Http\Middleware\Workspace\MemberIsNotVerfiy::class,
        'member-is-verfiy' => \App\Http\Middleware\Workspace\MemberIsVerfiy::class,
        'ensure-verification-code-sent' => \App\Http\Middleware\Workspace\EnsureVerificationCodeSent::class,
        'identify-workspace-app' => \App\Http\Middleware\Workspace\IdentifyWorkspaceApp::class,
        'check-member-workspace' => \App\Http\Middleware\Workspace\CheckMemberWorkspace::class,
        'check-member-permission' => \App\Http\Middleware\Workspace\CheckMemberPermmision::class,
        'check-member-in-program-team' => \App\Http\Middleware\Workspace\CkeckMemberInProgramTeam::class,
        'redirect-with-task-tab' => \App\Http\Middleware\Workspace\RedirectWithTaskTab::class,
        'check-workspace-stroage-exit' => \App\Http\Middleware\Workspace\CheckWorkspaceStroageExit::class,
        'delete-dir-workspace-stroage-is-empty' => \App\Http\Middleware\Workspace\DeleteDirWorkspaceStroageIsEmpty::class,
    ];
}
