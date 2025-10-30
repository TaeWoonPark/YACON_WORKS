<div>
    <h2>タスク一覧</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>タイトル</th>
            <th>ステータス</th>
        </tr>
        @foreach ($this->tasks as $task)
            <tr>
                <td>{{ $task['id'] }}</td>
                <td>{{ $task['title'] }}</td>
                <td>{{ $task['status'] }}</td>
            </tr>
        @endforeach
    </table>
</div>
