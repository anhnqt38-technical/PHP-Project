<meta charset="utf-8">
<?php
    error_reporting(E_ALL ^ E_DEPRECATED);                                                         
    require_once('../Model/connect.php');
    error_reporting(1);

    $imageName = isset($_FILES["hinhanh"]["name"])
        ? basename($_FILES["hinhanh"]["name"])
        : '';
    $target_file = "../" . $imageName;
    $uploadOk = 1;

    if (isset($_POST['them']))
    {
        $namePr = '';
        $categoryPr = '';
        $pricePr = 0;
        $salePricePr = 0;
        $quantityPr = 0;
        $keywordPr = '';
        $descriptPr = '';
        $status = 0;

        $image = $imageName;
        if ($image == '')
        {
            $uploadOk = 0;
        } else
        {
            $check = getimagesize($_FILES["hinhanh"]["tmp_name"]);
            if ($check !== false)
            {
                $image = basename($_FILES["hinhanh"]["name"]);
                $uploadOk = 1;
            } else {
                $image = '';
?>
<script type="text/javascript">
window.location = 'product-add.php?notimage=notimage';
</script>
<?php
                $uploadOk = 0;
            }
        }


        //Upload image
        if (file_exists($target_file)) {
            $uploadOk = 0;
        }

        if ($uploadOk == 0)
        {
        } else {
            if (move_uploaded_file($_FILES["hinhanh"]["tmp_name"], $target_file)) {
                echo "The file " . basename($_FILES["hinhanh"]["name"]) . " has been uploaded.";
            } else {
            }
        }

        if (isset($_POST['ten_sanpham'])) {
            $namePr = $_POST['ten_sanpham'];
        }
         
        if (isset($_POST['id_danhmuc'])) {
            $categoryPr = $_POST['id_danhmuc'];
        }
        
        if (isset($_POST['gia_sanpham'])) {
            $pricePr = $_POST['gia_sanpham'];
        }

        if (isset($_POST['phantram_giam'])) {
            $salePricePr = $_POST['phantram_giam'];
        } 
       
        if (isset($_POST['soluong'])) {
            $quantityPr = $_POST['soluong'];
        }

        if (isset($_POST['tukhoa'])) {
            $keywordPr = $_POST['tukhoa'];
        } 

        if (isset($_POST['mota'])) {
            $descriptPr = $_POST['mota'];
        }

        if (isset($_POST['status'])) {
            $status = $_POST['status'];
        }

        // truy vấn
        $sql = "INSERT INTO products(name, category_id, image, description, price, saleprice, created, quantity,  keyword, status) 
                VALUES('$namePr', '$categoryPr', '$image', '$descriptPr', '$pricePr', '$salePricePr', now(), '$quantityPr', '$keywordPr', '$status');";
        $result = mysqli_query($conn,$sql);
        if($result)
        {
            header("location:product-list.php?addps=success");
            exit();
        }
        else {
            header("location:product-list.php?addpf=fail");
            exit();
        }
    }
?>