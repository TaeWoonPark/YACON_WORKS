<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\Task;
use App\Models\Payment;
use Illuminate\Support\Facades\Response;

class TaskController extends Controller
{
    // デモ画面表示
    public function demo()
    {
        // DBがある場合
        $facilities = Facility::with(['tasks', 'payments'])->get();

        // DBがない場合はダミーデータ
        if ($facilities->isEmpty()) {
            $facilities = collect([
                (object)[
                    'name' => '作業所A',
                    'tasks' => collect([
                        (object)['id' => 1, 'title' => 'タスクA', 'status' => '未着手'],
                        (object)['id' => 2, 'title' => 'タスクB', 'status' => '進行中'],
                    ]),
                    'payments' => collect([
                        (object)['task_id' => 1, 'amount' => 10000, 'date' => '2025-10-30'],
                        (object)['task_id' => 2, 'amount' => 20000, 'date' => '2025-10-31'],
                    ])
                ],
                (object)[
                    'name' => '作業所B',
                    'tasks' => collect([
                        (object)['id' => 3, 'title' => 'タスクC', 'status' => '完了'],
                    ]),
                    'payments' => collect([
                        (object)['task_id' => 3, 'amount' => 15000, 'date' => '2025-11-01'],
                    ])
                ]
            ]);
        }

        return view('demo', compact('facilities'));
    }

    // CSV出力
    public function exportCsv()
    {
        $facilities = Facility::with(['tasks', 'payments'])->get();

        $csvHeader = ['施設名', 'タスク名', 'ステータス', '支払額', '支払日'];
        $callback = function () use ($facilities, $csvHeader) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $csvHeader);

            foreach ($facilities as $facility) {
                foreach ($facility->tasks as $task) {
                    $payment = $facility->payments->firstWhere('task_id', $task->id);
                    fputcsv($handle, [
                        $facility->name,
                        $task->title,
                        $task->status,
                        $payment?->amount ?? '',
                        $payment?->date ?? '',
                    ]);
                }
            }
            fclose($handle);
        };

        return Response::stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tasks.csv"',
        ]);
    }
}
