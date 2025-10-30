<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>施設別作業進捗一覧</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-xl p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-indigo-700">施設別 作業進捗一覧</h1>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-indigo-100 text-left">
                    <th class="p-3">施設名</th>
                    <th class="p-3">タスク総数</th>
                    <th class="p-3">進行中</th>
                    <th class="p-3">完了</th>
                    <th class="p-3">支払い件数</th>
                    <th class="p-3">総支払額</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($facilities as $facility)
                    @php
                        $tasks = $facility->tasks ?? collect();
                        $payments = $facility->payments ?? collect();
                        $inProgress = $tasks->where('status', 2)->count();
                        $completed = $tasks->where('status', 3)->count();
                        $totalAmount = $payments->sum('amount');
                    @endphp
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 font-semibold text-gray-700">{{ $facility->name }}</td>
                        <td class="p-3">{{ $tasks->count() }}</td>
                        <td class="p-3 text-yellow-600">{{ $inProgress }}</td>
                        <td class="p-3 text-green-600">{{ $completed }}</td>
                        <td class="p-3">{{ $payments->count() }}</td>
                        <td class="p-3 text-right font-medium">¥{{ number_format($totalAmount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-center mt-8">
            <a href="/demo" class="text-indigo-600 hover:underline">← 戻る</a>
        </div>
    </div>

</body>

</html>
