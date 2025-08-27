<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppWebhookController;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;

Route::withoutMiddleware([TrimStrings::class, ConvertEmptyStringsToNull::class])
    ->middleware(['twilio.signature']) // nostra middleware sotto
    ->post('/twilio/whatsapp/incoming', [WhatsAppWebhookController::class, 'incoming'])
    ->name('twilio.whatsapp.incoming');

Route::post('/twilio/whatsapp/status', [WhatsAppWebhookController::class, 'statusCallback'])
     ->name('twilio.whatsapp.status'); // opzionale tracking delivery
