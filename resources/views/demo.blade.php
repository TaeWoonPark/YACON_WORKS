<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>Yacon Works デモ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4">Yacon Works デモ画面</h2>

        <!-- CSV出力ボタン（上に1つだけ） -->
        <a href="{{ route('tasks.exportCsv') }}" class="btn btn-success mb-3">CSV出力</a>

        <!-- デモ用固定データ -->
        @php
            $facilities = [
                [
                    'name' => '施設A',
                    'tasks' => [
                        ['title' => 'タスクA', 'status' => '未着手'],
                        ['title' => 'タスクB', 'status' => '進行中'],
                    ],
                    'payments' => [
                        ['amount' => 1000, 'date' => '2025-10-01'],
                        ['amount' => 2000, 'date' => '2025-10-05'],
                    ],
                ],
                [
                    'name' => '施設B',
                    'tasks' => [['title' => 'タスクC', 'status' => '完了']],
                    'payments' => [['amount' => 1500, 'date' => '2025-10-03']],
                ],
            ];
            $userName = 'デモユーザー';
        @endphp

        <!-- ようこそ表示 -->

        <div class="user-info">
            ようこそ、<strong>{{ $userName }}</strong> さん
            <form method="get" action="{{ route('demo.logout') }}" style="display:inline;">
                <button type="submit" class="btn btn-outline-danger btn-sm">ログアウト</button>
            </form>
        </div>

        <!-- 施設・タスク表示 -->
        @foreach ($facilities as $facility)
            <div class="card mb-3">
                <div class="card-header">{{ $facility['name'] }}</div>
                <div class="card-body">
                    <h5>タスク一覧</h5>
                    <ul>
                        @foreach ($facility['tasks'] as $task)
                            <li>{{ $task['title'] }} [{{ $task['status'] }}]</li>
                        @endforeach
                    </ul>

                    <h5>支払一覧</h5>
                    <ul>
                        @foreach ($facility['payments'] as $payment)
                            <li>{{ $payment['amount'] }}円 - {{ $payment['date'] }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>

<footer class="mt-5 text-center py-3 text-muted border-top">
    © 2025 平泉バイオレジリエンス研究所 — YACON_MAN_WORKS
</footer>

</body>

</html>
