
<?php
$mysqli = new mysqli("localhost", "root", "", "db_fashion_mylishop");
$mysqli->set_charset("utf8mb4");

if ($mysqli->connect_error) {
    die("Kết nối thất bại: " . $mysqli->connect_error);
}

// Lấy danh sách danh mục
$sql = "SELECT * FROM categories";
$result = $mysqli->query($sql);

if (!$result) {
    die("Lỗi truy vấn danh mục: " . $mysqli->error);
}

// Tự nhận diện tên cột
$fields = $result->fetch_fields();
$columns = [];

foreach ($fields as $field) {
    $columns[] = $field->name;
}

// Tìm cột ID
$idCandidates = ['id_danhmuc', 'id', 'category_id', 'id_category'];

// Tìm cột tên danh mục
$nameCandidates = ['ten_danhmuc', 'name', 'category_name', 'ten', 'title'];

$idColumn = null;
$nameColumn = null;

foreach ($idCandidates as $candidate) {
    if (in_array($candidate, $columns)) {
        $idColumn = $candidate;
        break;
    }
}

foreach ($nameCandidates as $candidate) {
    if (in_array($candidate, $columns)) {
        $nameColumn = $candidate;
        break;
    }
}

// Nếu không tìm thấy tên cột phổ biến,
// sử dụng hai cột đầu tiên để hiển thị
if ($idColumn === null && isset($columns[0])) {
    $idColumn = $columns[0];
}

if ($nameColumn === null && isset($columns[1])) {
    $nameColumn = $columns[1];
}

if ($idColumn === null || $nameColumn === null) {
    die("Không xác định được cấu trúc bảng categories.");
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>

    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 5px;
        }

        h2 {
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .btn-add {
            background: orange;
            color: white;
            width: 100%;
        }

        .btn-reset {
            background: gray;
            color: white;
            width: 100%;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Thêm sản phẩm</h2>

    <form action="productadd-back.php"
          method="POST"
          enctype="multipart/form-data">

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text"
                   name="ten_sanpham"
                   class="form-control"
                   placeholder="Nhập tên sản phẩm"
                   required>
        </div>

        <div class="form-group">
            <label>Danh mục sản phẩm</label>

            <select name="id_danhmuc" class="form-control" required>

                <option value="">-- Chọn danh mục --</option>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <option value="<?php echo htmlspecialchars($row[$idColumn]); ?>">
                        <?php echo htmlspecialchars($row[$nameColumn]); ?>
                    </option>

                <?php } ?>

            </select>
        </div>

        <div class="row">

            <div class="col-md-6 form-group">
                <label>Giá sản phẩm</label>
                <input type="number"
                       name="gia_sanpham"
                       class="form-control"
                       placeholder="Nhập giá sản phẩm"
                       min="0"
                       required>
            </div>

            <div class="col-md-6 form-group">
                <label>Phần trăm giảm (nếu có)</label>
                <input type="number"
                       name="phantram_giam"
                       class="form-control"
                       value="0"
                       min="0"
                       max="100">
            </div>

        </div>

        <div class="form-group">
            <label>Số lượng sản phẩm</label>
            <input type="number"
                   name="soluong"
                   class="form-control"
                   placeholder="Nhập số lượng sản phẩm"
                   min="0"
                   required>
        </div>

        <div class="form-group">
            <label>Chọn hình ảnh sản phẩm</label>
            <input type="file"
                   name="hinhanh"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp"
                   required>
        </div>

        <div class="form-group">
            <label>Nhập từ khóa cho khách hàng tìm kiếm</label>
            <input type="text"
                   name="tukhoa"
                   class="form-control"
                   placeholder="Nhập từ khóa tìm kiếm">
        </div>

        <div class="form-group">
            <label>Mô tả sản phẩm</label>
            <textarea name="mota"
                      class="form-control"
                      rows="4"></textarea>
        </div>

        <div class="row">

            <div class="col-md-6">
                <button type="submit"
                        name="them"
                        class="btn btn-add">
                    Thêm
                </button>
            </div>

            <div class="col-md-6">
                <button type="reset"
                        class="btn btn-reset">
                    Thiết lập lại
                </button>
            </div>

        </div>

    </form>

</div>

</body>
</html>

<?php
$mysqli->close();
?>