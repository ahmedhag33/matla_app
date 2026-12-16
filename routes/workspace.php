<?php

use App\Http\Controllers\Workspace\Auth\ForgetPasswordController;
use App\Http\Controllers\Workspace\Auth\LoginController;
use App\Http\Controllers\Workspace\Auth\RegisterController;
use App\Http\Controllers\Workspace\Auth\VerificationController;
use App\Http\Controllers\Workspace\EpisodeController;
use App\Http\Controllers\Workspace\HomeController;
use App\Http\Controllers\Workspace\InventionController;
use App\Http\Controllers\Workspace\MemberController;
use App\Http\Controllers\Workspace\NewsController;
use App\Http\Controllers\Workspace\ProgramController;
use App\Http\Controllers\Workspace\SegmentController;
use App\Http\Controllers\Workspace\TasksController;
use App\Http\Controllers\Workspace\TopicController;
use App\Http\Controllers\Workspace\WorkspaceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('member')->group(function () {
    Route::middleware('member-is-authenticate')->group(function () {
        // add controller for auth
        Route::controller(LoginController::class)->group(function () {
            Route::get('/login', 'index')->name('workspace.auth.login');
            // add route to login
            Route::post('/login', 'login')->name('workspace.auth.login.post');
        });
        Route::controller(RegisterController::class)->group(function () {
            Route::get('/register', 'index')->name('workspace.auth.register');
            // add route to register
            Route::post('/register', 'register')->name('workspace.auth.register.post');
            // add route to invention register form
            Route::get('/invention-register/{token}', 'inventionRegisterForm')->name('workspace.auth.invention-register');
            // add route to invention register form post
            Route::post('/invention-register', 'inventionRegister')->name('workspace.auth.invention-register.post');
        });
        Route::controller(ForgetPasswordController::class)->group(function () {
            Route::get('/forget-password', 'forgetPage')->name('workspace.auth.forget-password');
            // add route to forget password
            Route::post('/forget-password', 'forget')->name('workspace.auth.forget-password.post');
            // add route to forget password
            Route::get('/verify-password', 'verifyPage')
                ->middleware('ensure-verification-code-sent')
                ->name('workspace.auth.verify-password');
            // add route to forget password
            Route::post('/verify-password', 'verify')->name('workspace.auth.verify-password.post');
            // add route to reset password
            Route::get('/reset-password', 'resetPasswordPage')
                ->middleware('ensure-verification-code-sent')
                ->name('workspace.auth.reset-password');
            // add route to reset password
            Route::post('/reset-password', 'resetPassord')->name('workspace.auth.reset-password.post');
        });
    });
    Route::middleware('member-not-authenticate')->group(function () {
        Route::prefix('verification')->middleware('member-is-verfiy')->group(function () {
            Route::controller(VerificationController::class)->group(function () {
                // add route to verify email
                Route::get('/', 'index')->name('workspace.verification.index');
                // add route to verify email
                Route::post('/verify', 'verify')->name('workspace.verification.verify');
                // add route to resend verification code
                Route::get('/resend', 'resend')->name('workspace.verification.resend');
                // add route to invention verification page
                Route::get('/invention-verify/{token}', 'inventionPage')->name('workspace.auth.invention-verify');
                // add route to handle invention verification
                Route::get('/verify-done/{token}', 'verfiyDone')->name('workspace.auth.verify-done');
            });
        });
        Route::middleware('member-is-not-verfiy')->group(function () {
            // add controller for member
            Route::controller(MemberController::class)->group(function () {
                Route::get('/', 'index')->name('workspace.member.index');
                // add route to accept workspace invitation
                Route::post('/accept-invitation', 'acceptInvitation')->name('workspace.member.accept-invitation');
                // add route to logout
                Route::get('/logout', 'logout')->name('workspace.member.logout');
            });
            Route::controller(WorkspaceController::class)->middleware('check-member-permission:add-workspace')->prefix('create-workspace')->group(function () {
                Route::get('/', 'createPage')->name('workspace.create-workspace.index');
                // add route to handle workspace step
                Route::post('/validate/{step}', 'step')->name('workspace.create-workspace.step');
                // add route to store workspace
                Route::post('/', 'store')->name('workspace.create-workspace.store');
            });
        });
    });
});
Route::prefix('{slug}/workspace')->middleware(['member-not-authenticate', 'member-is-not-verfiy', 'identify-workspace-app', 'check-member-workspace'])->group(function () {
    Route::controller(HomeController::class)->group(function () {
        Route::get('/', 'index')->name('workspace.dashboard.index');
        // add route to mark a notification as read
        Route::post('/read-notification', 'readNotification')->name('workspace.dashboard.read-notification');
    });
    Route::prefix('inventions')->controller(InventionController::class)->group(function () {
        Route::get('/', 'index')->name('workspace.invention.index')
            ->middleware('check-member-permission:invite-members');
        // add route to show invention details
        Route::post('/', 'create')->name('workspace.invention.create')
            ->middleware('check-member-permission:invite-members');
    });
    Route::prefix('programs')->controller(ProgramController::class)->group(function () {
        Route::get('/', 'index')->name('workspace.program.index')
            ->middleware('check-member-permission:view-program');
        // add route to show program details by slug
        Route::get('{programSlug}', 'details')->name('workspace.program.details')
            ->middleware(['check-member-permission:view-program', 'check-member-in-program-team']);
        // add route to handle program step validation
        Route::post('/validate/{step}', 'step')->name('workspace.program.step')
            ->middleware('check-member-permission:add-program');
        // add route to create a new program
        Route::post('/', 'create')->name('workspace.program.create')
            ->middleware('check-member-permission:add-program');
        // add route to get program by ID
        Route::post('/get-by-id', 'getById')->name('workspace.program.get-by-id')
            ->middleware('check-member-permission:edit-program');
        // add route to delete a program
        Route::delete('/delete', 'delete')->name('workspace.program.delete')
            ->middleware('check-member-permission:delete-program');
    });
    Route::prefix('episodes')->controller(EpisodeController::class)->group(function () {
        // add route to retrieve all episodes for a given program
        Route::get('/all/{programSlug}', 'all')->name('workspace.episode.all')
            ->middleware('check-member-permission:view-episodes');
        // add route to handle episode step validation
        Route::post('/validate/{step}', 'step')->name('workspace.episode.step')
            ->middleware('check-member-permission:add-episodes');
        // add route to create a new episode
        Route::post('/', 'create')->name('workspace.episode.create')
            ->middleware('check-member-permission:add-episodes');
        // add route to get episode by ID
        Route::post('/get-by-id', 'getById')->name('workspace.episode.get-by-id')
            ->middleware('check-member-permission:view-episodes');
        // add route to delete an episode
        Route::delete('/delete', 'delete')->name('workspace.episode.delete')
            ->middleware('check-member-permission:delete-episodes');
        // add route to show episode details by slug
        Route::get('{episodeSlug}', 'details')->name('workspace.episode.details')
            ->middleware(['check-member-permission:view-episodes']);
    });
    Route::prefix('segments')->controller(SegmentController::class)->group(function () {
        // add route to create or update a segment
        Route::post('/', 'createOrUpdate')->name('workspace.segment.create-or-update')
            ->middleware('check-member-permission:add-segments');
        // add route to get segment by ID
        Route::post('/get-by-id', 'getById')->name('workspace.segment.get-by-id')
            ->middleware('check-member-permission:view-segments');
        // add route to delete a segment
        Route::delete('/delete', 'delete')->name('workspace.segment.delete')
            ->middleware('check-member-permission:delete-segments');
        // add route to sort a segment
        Route::post('/sort', 'sort')->name('workspace.segment.sort')
            ->middleware('check-member-permission:edit-segments');
    });
    Route::prefix('tasks')->controller(TasksController::class)->group(function () {
        // add route to display the list of tasks
        Route::get('/', 'index')->name('workspace.tasks.index')
            ->middleware('check-member-permission:view-task');
        // add route to retrieve all tasks
        Route::get('/all', 'all')->name('workspace.tasks.all')
            ->middleware('check-member-permission:view-task');
        // add route to search for tasks based on the selected program
        Route::post('/search', 'search')->name('workspace.episode.search')
            ->middleware('check-member-permission:view-task');
        // add route to search for segments based on the selected episode
        Route::post('/search-segments', 'searchSegments')->name('workspace.episode.search-segments')
            ->middleware('check-member-permission:view-task');
        // add route to handle task step validation
        Route::post('/validate/{taskStep}', 'step')->name('workspace.tasks.step')
            ->middleware('check-member-permission:add-task');
        // add route to create a new task
        Route::post('/', 'create')->name('workspace.tasks.create')
            ->middleware('check-member-permission:add-task');
        // add route to delete a task
        Route::delete('/delete', 'delete')->name('workspace.tasks.delete')
            ->middleware('check-member-permission:delete-task');
        // add route to display the "My Tasks" page
        Route::get('/my-tasks', 'myTasks')->name('workspace.tasks.my-tasks')
            ->middleware(['redirect-with-task-tab', 'check-member-permission:my-tasks']);
        // add route to update the status of a task
        Route::post('/update-status', 'updateTaskStatus')->name('workspace.tasks.update-status')
            ->middleware('check-member-permission:my-tasks');
    });
    Route::prefix('news')->controller(NewsController::class)->group(function () {
        // add route to display the list of news
        Route::get('/', 'index')->name('workspace.news.index')
            ->middleware(['check-member-permission:view-news']);
        // add route to retrieve all news items
        Route::get('/all', 'all')->name('workspace.news.all')
            ->middleware(['check-member-permission:view-news']);
        // add route to handle news file upload
        Route::post('/upload', 'uploadFile')->name('workspace.news.upload')
            ->middleware(['check-member-permission:add-news', 'check-workspace-stroage-exit:news']);
        // add route to delete a news file
        Route::delete('/delete', 'deleteFile')->name('workspace.news.destroy-file')
            ->middleware(['check-member-permission:add-news']);
        // add route to validate a specific step of the news form
        Route::post('/validate/{newsStep}', 'validateStep')->name('workspace.news.step')
            ->middleware('check-member-permission:add-news');
        // add route to create or update a news item
        Route::post('/', 'createOrUpdate')->name('workspace.news.create-or-update')
            ->middleware('check-member-permission:add-news');
        // add route to delete a news item
        Route::delete('/delete-news', 'delete')->name('workspace.news.delete')
            ->middleware('check-member-permission:delete-news');
        // add route to get a news item by its ID
        Route::post('/getbyId', 'getbyId')->name('workspace.news.getbyId')
            ->middleware('check-member-permission:view-news');
    });
    Route::prefix('topics')->controller(TopicController::class)->group(function () {
        // add route to display the list of topics
        Route::get('/', 'index')->name('workspace.topics.index')
            ->middleware(['check-member-permission:view-topics']);
        // add route to retrieve all topics
        Route::get('/all', 'all')->name('workspace.topics.all')
            ->middleware(['check-member-permission:view-topics']);
        // add route to handle topic file upload
        Route::post('/upload', 'uploadFile')->name('workspace.topics.upload')
            ->middleware(['check-member-permission:add-topics', 'check-workspace-stroage-exit:topics']);
        // add route to delete a topic file
        Route::delete('/delete', 'deleteFile')->name('workspace.topics.destroy-file')
            ->middleware(['check-member-permission:add-topics']);
        // add route to validate a specific step of the topic form
        Route::post('/validate/{topicsStep}', 'validateStep')->name('workspace.topics.step')
            ->middleware('check-member-permission:add-topics');
        // add route to create or update a topic
        Route::post('/', 'createOrUpdate')->name('workspace.topics.create-or-update')
            ->middleware('check-member-permission:add-topics');
        // add route to delete a topic
        Route::delete('/delete-topics', 'delete')->name('workspace.topics.delete')
            ->middleware('check-member-permission:delete-topics');
        // add route to get a topic by its ID
        Route::post('/getbyId', 'getbyId')->name('workspace.topics.getbyId')
            ->middleware('check-member-permission:view-topics');
    });
});
