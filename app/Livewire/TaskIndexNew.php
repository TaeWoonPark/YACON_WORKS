<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskController extends Controller
{
    public function exportCsv()
    {
        $tasks = Task::all(); // DB接続できる場合
        // DB接続がまだの場合はダミーデータ
        if ($tasks->isEmpty()) {
            $tasks = collect([
                ['id' => 1, 'title' => 'タスクA', 'status' => '未着手'],
                ['id' => 2, 'title' => 'タスクB', 'status' => '進行中'],
                ['id' => 3, 'title' => 'タスクC', 'status' => '完了'],
            ]);
        }

        $response = new StreamedResponse(function () use ($tasks) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'タイトル', 'ステータス']);

            foreach ($tasks as $task) {
                fputcsv($handle, [$task['id'], $task['title'], $task['status']]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="tasks.csv"');

        return $response;
    }
}
