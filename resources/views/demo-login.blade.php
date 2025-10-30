<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>デモログイン</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card mx-auto shadow-sm" style="max-width: 400px;">
            <div class="card-body">
                <h4 class="text-center mb-4">デモログイン</h4>

                <form method="POST" action="{{ route('demo.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">メールアドレス</label>
                        <input type="text" id="email" name="email" class="form-control"
                            placeholder="demo@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">パスワード</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="password" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">ログイン</button>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</body>

</html>
