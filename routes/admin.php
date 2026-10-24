<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PageTypeController;
use App\Http\Controllers\Admin\TeamTypeController;
use App\Http\Controllers\Admin\CourseLevelController;
use App\Http\Controllers\Admin\GalleryTypeController;
use App\Http\Controllers\Admin\EventTypeController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\ContactController;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::middleware('can:isAdmin')->group(function () {
            // Trash routes (before the resource)
            Route::get('settings/trash', [SettingController::class, 'trash'])->name('settings.trash');
            Route::patch('settings/{id}/restore', [SettingController::class, 'restore'])->name('settings.restore');
            Route::delete('settings/{id}/force-delete', [SettingController::class, 'forceDelete'])->name('settings.force-delete');
            Route::delete('settings-trash/empty', [SettingController::class, 'emptyTrash'])->name('settings.empty-trash');

            Route::resource('settings', SettingController::class)->except(['show']);
        });
        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('page-types/{id}/force-delete', [PageTypeController::class, 'forceDelete'])->name('page-types.force-delete');
            Route::delete('page-types-trash/empty', [PageTypeController::class, 'emptyTrash'])->name('page-types.empty-trash');
            // Page Types: admins and editors can create, edit, delete to trash and restore
            Route::get('page-types/trash', [PageTypeController::class, 'trash'])->name('page-types.trash');
            Route::patch('page-types/{id}/restore', [PageTypeController::class, 'restore'])->name('page-types.restore');
            Route::resource('page-types', PageTypeController::class)->except(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            // Team Types: admins and editors can create, edit, trash and restore
            Route::get('team-types/trash', [TeamTypeController::class, 'trash'])->name('team-types.trash');
            Route::patch('team-types/{id}/restore', [TeamTypeController::class, 'restore'])->name('team-types.restore');
            Route::delete('team-types/{id}/force-delete', [TeamTypeController::class, 'forceDelete'])->name('team-types.force-delete');
            Route::delete('team-types-trash/empty', [TeamTypeController::class, 'emptyTrash'])->name('team-types.empty-trash');
            Route::resource('team-types', TeamTypeController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('course-levels/{id}/force-delete', [CourseLevelController::class, 'forceDelete'])->name('course-levels.force-delete');
            Route::delete('course-levels-trash/empty', [CourseLevelController::class, 'emptyTrash'])->name('course-levels.empty-trash');
            Route::get('course-levels/trash', [CourseLevelController::class, 'trash'])->name('course-levels.trash');
            Route::patch('course-levels/{id}/restore', [CourseLevelController::class, 'restore'])->name('course-levels.restore');
            Route::resource('course-levels', CourseLevelController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            // Gallery Types: admins and editors can create, edit, trash and restore
            Route::get('gallery-types/trash', [GalleryTypeController::class, 'trash'])->name('gallery-types.trash');
            Route::patch('gallery-types/{id}/restore', [GalleryTypeController::class, 'restore'])->name('gallery-types.restore');
            Route::delete('gallery-types/{id}/force-delete', [GalleryTypeController::class, 'forceDelete'])->name('gallery-types.force-delete');
            Route::delete('gallery-types-trash/empty', [GalleryTypeController::class, 'emptyTrash'])->name('gallery-types.empty-trash');
            Route::resource('gallery-types', GalleryTypeController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('event-types/{id}/force-delete', [EventTypeController::class, 'forceDelete'])->name('event-types.force-delete');
            Route::delete('event-types-trash/empty', [EventTypeController::class, 'emptyTrash'])->name('event-types.empty-trash');
            // Event Types: admins and editors can create, edit, trash and restore
            Route::get('event-types/trash', [EventTypeController::class, 'trash'])->name('event-types.trash');
            Route::patch('event-types/{id}/restore', [EventTypeController::class, 'restore'])->name('event-types.restore');
            Route::resource('event-types', EventTypeController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('pages/{id}/force-delete', [PageController::class, 'forceDelete'])->name('pages.force-delete');
            Route::delete('pages-trash/empty', [PageController::class, 'emptyTrash'])->name('pages.empty-trash');
            // Pages: admins and editors can create, edit, trash and restore
            Route::get('pages/trash', [PageController::class, 'trash'])->name('pages.trash');
            Route::patch('pages/{id}/restore', [PageController::class, 'restore'])->name('pages.restore');
            Route::resource('pages', PageController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            // Teams: admins and editors can create, edit, trash and restore
            Route::get('teams/trash', [TeamController::class, 'trash'])->name('teams.trash');
            Route::patch('teams/{id}/restore', [TeamController::class, 'restore'])->name('teams.restore');
            Route::delete('teams/{id}/force-delete', [TeamController::class, 'forceDelete'])->name('teams.force-delete');
            Route::delete('teams-trash/empty', [TeamController::class, 'emptyTrash'])->name('teams.empty-trash');
            Route::resource('teams', TeamController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('courses/{id}/force-delete', [CourseController::class, 'forceDelete'])->name('courses.force-delete');
            Route::delete('courses-trash/empty', [CourseController::class, 'emptyTrash'])->name('courses.empty-trash');
            // Courses: admins and editors can create, edit, trash and restore
            Route::get('courses/trash', [CourseController::class, 'trash'])->name('courses.trash');
            Route::patch('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
            Route::resource('courses', CourseController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('events/{id}/force-delete', [EventController::class, 'forceDelete'])->name('events.force-delete');
            Route::delete('events-trash/empty', [EventController::class, 'emptyTrash'])->name('events.empty-trash');
            // Events: admins and editors can create, edit, trash and restore
            Route::get('events/trash', [EventController::class, 'trash'])->name('events.trash');
            Route::patch('events/{id}/restore', [EventController::class, 'restore'])->name('events.restore');
            Route::resource('events', EventController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('videos/{id}/force-delete', [VideoController::class, 'forceDelete'])->name('videos.force-delete');
            Route::delete('videos-trash/empty', [VideoController::class, 'emptyTrash'])->name('videos.empty-trash');
            // Videos: admins and editors can create, edit, trash and restore
            Route::get('videos/trash', [VideoController::class, 'trash'])->name('videos.trash');
            Route::patch('videos/{id}/restore', [VideoController::class, 'restore'])->name('videos.restore');
            Route::resource('videos', VideoController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('photos/{id}/force-delete', [PhotoController::class, 'forceDelete'])->name('photos.force-delete');
            Route::delete('photos-trash/empty', [PhotoController::class, 'emptyTrash'])->name('photos.empty-trash');
            // Photos: admins and editors can create, edit, trash and restore
            Route::get('photos/trash', [PhotoController::class, 'trash'])->name('photos.trash');
            Route::patch('photos/{id}/restore', [PhotoController::class, 'restore'])->name('photos.restore');
            Route::get('photos/bulk-create', [PhotoController::class, 'bulkCreate'])->name('photos.bulk-create');
            Route::post('photos/bulk-store', [PhotoController::class, 'bulkStore'])->name('photos.bulk-store');
            Route::get('gallery-types/{gallery_type}/photos', [GalleryTypeController::class, 'photos'])
                ->withTrashed()
                ->name('gallery-types.photos');
            Route::resource('photos', PhotoController::class)->withTrashed(['show']);
        });

        // Permanent deletion is admin-only
        Route::middleware('can:isAdmin')->group(function () {
            Route::delete('contacts/{id}/force-delete', [ContactController::class, 'forceDelete'])->name('contacts.force-delete');
            Route::delete('contacts-trash/empty', [ContactController::class, 'emptyTrash'])->name('contacts.empty-trash');
            // Contacts: admins and editors can read, update, trash and restore
            Route::get('contacts/trash', [ContactController::class, 'trash'])->name('contacts.trash');
            Route::patch('contacts/{id}/restore', [ContactController::class, 'restore'])->name('contacts.restore');
            Route::patch('contacts/{contact}/toggle-status', [ContactController::class, 'toggleStatus'])->name('contacts.toggle-status');

            Route::resource('contacts', ContactController::class)
                ->only(['index', 'show', 'edit', 'update', 'destroy'])
                ->withTrashed(['show']);
        });

        // Future CRUD routes:
        // Route::resource('pages', PageController::class);
        // Route::resource('teams', TeamController::class);
    });
