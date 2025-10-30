<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DemoCsvController extends Controller
{
    public function showLogin()
    {
        return view('demo-login');
    }

    public function login(Request $request)
    {
        // ログイン処理
    }

    public function showDemo()
    {
        // デモ画面表示
    }

    public function logout()
    {
        Session::forget('userName');
        return redirect()->route('demo.login');
    }

    public function exportCsv()
    {
        $tasks = [
            ['id' => 1, 'title' => 'ヤーコン洗浄', 'status' => '未着手'],
            ['id' => 2, 'title' => 'スライス作業', 'status' => '進行中'],
            ['id' => 3, 'title' => '真空パック', 'status' => '完了'],
        ];

        $response = new StreamedResponse(function () use ($tasks) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'タイトル', 'ステータス']);
            foreach ($tasks as $task) {
                fputcsv($handle, $task);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        $response->headers->set('Content-Disposition', 'attachment; filename="tasks.csv"');

        return $response;
    }
}
