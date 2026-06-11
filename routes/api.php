<?php

declare(strict_types=1);

use App\Http\Controllers\Api\BulkNotificationController;
use App\Http\Controllers\Api\SubscriberNotificationsController;
use Illuminate\Support\Facades\Route;

Route::post('/notifications/bulk', BulkNotificationController::class);
Route::get('/subscribers/{subscriberId}/notifications', SubscriberNotificationsController::class);
