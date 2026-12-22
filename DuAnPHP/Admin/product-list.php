
<?php
    include 'header.php';
    require_once("../model/connect.php");

    // Thông báo xóa sản phẩm
    if (isset($_GET['ps'])) {
        echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
    }

    if (isset($_GET['pf'])) {
        echo "<script>alert('Không thể xóa sản phẩm!');</script>";
    }

    // Thông báo thêm sản phẩm
    if (isset($_GET['addps'])) {
        echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
    }

    if (isset($_GET['addpf'])) {
        echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
    }

    // Lấy danh sách sản phẩm
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
?>

<!-- Page content -->
<div id="page-wrapper">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Danh sách sản phẩm</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <table class="table table-striped table-bordered table-hover"
                       id="dataTables-example">

                    <thead>
                        <tr align="center">
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Mã danh mục</th>
                            <th>Hình ảnh</th>
                            <th>Giá</th>
                            <th>Giảm giá</th>
                            <th>Chỉnh sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    if ($result) {

                        $stt = 1;

                        while ($row = mysqli_fetch_assoc($result)) {

                            // Lấy hình ảnh
                            if (!empty($row['image'])) {
                                $thumbImage = "../" . $row['image'];
                            } else {
                                $thumbImage = "";
                            }
                    ?>

                        <tr align="center">

                            <!-- STT -->
                            <td>
                                <?php echo $stt++; ?>
                            </td>

                            <!-- Tên sản phẩm -->
                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <!-- Mã danh mục -->
                            <td>
                                <?php echo htmlspecialchars($row['category_id']); ?>
                            </td>

                            <!-- Hình ảnh -->
                            <td>
                                <?php if (!empty($thumbImage)) { ?>
                                    <img src="<?php echo htmlspecialchars($thumbImage); ?>"
                                         width="100"
                                         height="100"
                                         style="object-fit: cover;">
                                <?php } else { ?>
                                    Chưa có ảnh
                                <?php } ?>
                            </td>

                            <!-- Giá -->
                            <td>
                                <?php echo number_format($row['price'], 0, ',', '.'); ?> VNĐ
                            </td>

                            <!-- Giá sau giảm -->
                            <td>
                                <?php
                                    if ($row['saleprice'] > 0) {
                                        echo number_format($row['saleprice'], 0, ',', '.') . " VNĐ";
                                    } else {
                                        echo "Không giảm";
                                    }
                                ?>
                            </td>

                            <!-- Chỉnh sửa -->
                            <td class="center">
                                <a href="product-edit.php?idProduct=<?php echo $row['id']; ?>">
                                    <i class="fa fa-pencil fa-lg"
                                       title="Chỉnh sửa"></i>
                                </a>
                            </td>

                            <!-- Xóa -->
                            <td class="center">
                                <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                    <i class="fa fa-trash-o fa-lg"
                                       title="Xóa"></i>
                                </a>
                            </td>

                        </tr>

                    <?php
                        }

                    } else {
                        echo "<tr><td colspan='8' align='center'>Lỗi truy vấn: "
                             . htmlspecialchars(mysqli_error($conn))
                             . "</td></tr>";
                    }
                    ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>

<?php
    mysqli_close($conn);
?>
