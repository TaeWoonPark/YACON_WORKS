<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Http\Controllers\DemoCsvController;

Route::get('/demo-login', [DemoCsvController::class, 'showLogin'])->name('demo.login');
Route::post('/demo-login', [DemoCsvController::class, 'login'])->name('demo.login.submit');
Route::get('/demo', [DemoCsvController::class, 'showDemo'])->name('demo');
Route::get('/demo/logout', [DemoCsvController::class, 'logout'])->name('demo.logout');
Route::get('/demo/export-csv', [DemoCsvController::class, 'exportCsv'])
    ->name('tasks.exportCsv');

/*
|--------------------------------------------------------------------------
| デモログイン画面
|--------------------------------------------------------------------------
*/
Route::get('/demo-login', function () {
    return view('demo-login');
})->name('demo.login');

/*
|--------------------------------------------------------------------------
| ログイン処理（擬似ログイン）
|--------------------------------------------------------------------------
*/
Route::post('/demo-login', function (Request $request) {
    $userName = $request->input('email', 'デモユーザー');
    Session::put('userName', $userName);
    return redirect()->route('demo');
})->name('demo.login.submit');

/*
|--------------------------------------------------------------------------
| デモダッシュボード画面
|--------------------------------------------------------------------------
*/
Route::get('/demo', function () {
    $userName = Session::get('userName', 'デモユーザー');

    // 固定データ
    $facilities = [
        [
            'name' => '平泉作業所',
            'tasks' => [
                ['title' => 'ヤーコン皮むき', 'status' => '進行中'],
                ['title' => '乾燥作業', 'status' => '完了'],
            ],
            'payments' => [
                ['amount' => 5000, 'date' => '2025-10-30'],
                ['amount' => 3200, 'date' => '2025-10-25'],
            ],
        ],
        [
            'name' => '一関ワークセンター',
            'tasks' => [
                ['title' => 'パック詰め', 'status' => '未着手'],
            ],
            'payments' => [
                ['amount' => 2100, 'date' => '2025-10-28'],
            ],
        ],
    ];

    return view('demo', compact('facilities', 'userName'));
})->name('demo');

/*
|--------------------------------------------------------------------------
| CSV出力機能
|--------------------------------------------------------------------------
*/
Route::get('/demo/export-csv', [DemoCsvController::class, 'exportCsv'])
    ->name('tasks.exportCsv');

/*
|--------------------------------------------------------------------------
| ログアウト処理
|--------------------------------------------------------------------------
*/
Route::get('/demo/logout', function () {
    Session::forget('userName');
    return redirect()->route('demo.login');
})->name('demo.logout');
