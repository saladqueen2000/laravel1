<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin khách sạn</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">THÔNG TIN KHÁCH SẠN</h4>
        </div>
        <div class="card-body">
            <hr>
            <div class="mb-2"><strong>Tên khách sạn:</strong> {{ $tenKS }}</div>
            <div class="mb-2"><strong>Địa chỉ:</strong> {{ $diaChi }}</div>
            <div class="mb-2"><strong>Số sao:</strong> {{ $soSao }}</div>
            <div class="mb-2"><strong>Giá phòng trung bình:</strong> {{ $giaPhong }}</div>
            <div class="mb-2"><strong>Mô tả:</strong> {{ $moTa }}</div>
        </div>
    </div>
</div>

</body>
</html>
