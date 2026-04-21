<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .profile-card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background: #fff; padding: 30px; margin-top: 50px; }
        .avatar { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center profile-card">
                <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="avatar mb-3">
                <h2 class="text-primary">{{ auth()->user()->name }}</h2>
                <p class="text-muted">Sinh viên ngành Công nghệ thông tin</p>
                <hr>
                <div class="text-start">
                    <p><strong>Mã sinh viên:</strong> <span class="badge bg-success" style="font-size: 1.1em;">{{ auth()->user()->student_id }}</span></p>
                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    <p><strong>Lớp:</strong> D18CNPM2 (Ví dụ)</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-danger">Đăng xuất</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>