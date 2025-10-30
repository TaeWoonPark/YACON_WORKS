<?php

use Illuminate\Support\Facades\Route; // ← これを追加
use App\Models\Facility;
use App\Models\Task;
use App\Models\Payment;

Route::get('/demo', function () {
    $facilities = Facility::all();
    $tasks = Task::all();
    $payments = Payment::all();

    return view('demo', compact('facilities', 'tasks', 'payments'));
});
