<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Creator\ChapterController as CreatorChapterController;
use App\Http\Controllers\Creator\ComicController as CreatorComicController;
use App\Http\Controllers\Creator\DashboardController as CreatorDashboardController;
use App\Http\Controllers\Creator\PageController as CreatorPageController;
use App\Http\Controllers\CreatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReaderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/comics', [ComicController::class, 'index'])->name('comics.index');
Route::get('/comics/{comic}', [ComicController::class, 'show'])->name('comics.show');

Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
Route::get('/community/{communityPost}', [CommunityController::class, 'show'])->name('community.show');

Route::get('/creators', CreatorController::class)->name('creators.index');
Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profiles.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/read/{comic}/{chapter}', [ReaderController::class, 'show'])->name('reader.show');
});

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/library', LibraryController::class)->name('library.index');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::post('/comics/{comic}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/community', [CommunityController::class, 'store'])->name('community.store');
    Route::delete('/community/{communityPost}', [CommunityController::class, 'destroy'])->name('community.destroy');
    Route::post('/community/{communityPost}/comments', [PostCommentController::class, 'store'])->name('post-comments.store');
    Route::delete('/post-comments/{postComment}', [PostCommentController::class, 'destroy'])->name('post-comments.destroy');

    Route::post('/comics/{comic}/like', [LikeController::class, 'comic'])->name('likes.comic');
    Route::post('/community/{communityPost}/like', [LikeController::class, 'post'])->name('likes.post');

    Route::post('/comics/{comic}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');

    Route::post('/users/{user:username}/follow', [FollowController::class, 'toggle'])->name('follows.toggle');

    Route::post('/read/{comic}/{chapter}/progress', [ReaderController::class, 'progress'])->name('reader.progress');
});

Route::middleware(['auth', 'role:admin,creator'])->prefix('creator')->name('creator.')->group(function (): void {
    Route::get('/dashboard', CreatorDashboardController::class)->name('dashboard');
    Route::get('/comics', [CreatorComicController::class, 'index'])->name('comics.index');
    Route::get('/comics/create', [CreatorComicController::class, 'create'])->name('comics.create');
    Route::post('/comics', [CreatorComicController::class, 'store'])->name('comics.store');
    Route::get('/comics/{comic}/edit', [CreatorComicController::class, 'edit'])->name('comics.edit');
    Route::patch('/comics/{comic}', [CreatorComicController::class, 'update'])->name('comics.update');
    Route::delete('/comics/{comic}', [CreatorComicController::class, 'destroy'])->name('comics.destroy');

    Route::post('/comics/{comic}/chapters', [CreatorChapterController::class, 'store'])->name('chapters.store');
    Route::patch('/comics/{comic}/chapters/{chapter}', [CreatorChapterController::class, 'update'])->name('chapters.update');
    Route::delete('/comics/{comic}/chapters/{chapter}', [CreatorChapterController::class, 'destroy'])->name('chapters.destroy');

    Route::post('/comics/{comic}/chapters/{chapter}/pages', [CreatorPageController::class, 'store'])->name('pages.store');
    Route::delete('/comics/{comic}/chapters/{chapter}/pages/{page}', [CreatorPageController::class, 'destroy'])->name('pages.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
    Route::patch('/comics/{comic}/publish', [AdminUserController::class, 'toggleComicPublish'])->name('comics.publish');
});

require __DIR__.'/settings.php';
