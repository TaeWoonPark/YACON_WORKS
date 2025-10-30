<!DOCTYPE html>
<html>

<head>
    <title>Demo Page</title>
</head>

<body>
    <h1>作業所一覧</h1>
    <ul>
        @foreach ($facilities as $facility)
            <li>{{ $facility->name }}</li>
        @endforeach
    </ul>

    <h1>タスク一覧</h1>
    <ul>
        @foreach ($tasks as $task)
            <li>{{ $task->title }} (施設ID: {{ $task->facility_id }}, ステータス: {{ $task->status }})</li>
        @endforeach
    </ul>

    <h1>支払い一覧</h1>
    <ul>
        @foreach ($payments as $payment)
            <li>施設ID: {{ $payment->facility_id }}, 金額: {{ $payment->amount }}</li>
        @endforeach
    </ul>
</body>

</html>
