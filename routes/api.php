<?php

use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/payments', [PaymentController::class, 'store']);

Route::post('/callbacks/{provider}', [PaymentController::class, 'callback']);
