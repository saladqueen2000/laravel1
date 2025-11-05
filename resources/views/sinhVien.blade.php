<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin sinh viên</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">THÔNG TIN SINH VIÊN</h4>
        </div>
        <div class="card-body">
            <hr>
            <div class="mb-2"><strong>Họ tên:</strong> {{ $hoTen }}</div>
            <div class="mb-2"><strong>Mã sinh viên:</strong> {{ $msv }}</div>
            <div class="mb-2"><strong>Lớp:</strong> {{ $lop }}</div>
            <div class="mb-2"><strong>Ngành học:</strong> {{ $nghanhHoc }}</div>
            <div class="mb-2"><strong>Năm học:</strong> {{ $namHoc }}</div>
        </div>
    </div>
</div>

</body>
</html>
