<?php
require_once __DIR__ .'/../navbar.php';
$thong_bao = $_GET['thong_bao'] ?? '';
$khoa_nv   = $_GET['khoa_nv'] ?? '';
$mo_khoa_nv = $_GET['mo_khoa_nv'] ?? '';

//thông báo khi xóa thành công nhân viên
if(isset($_GET['msg'])){
    if($_GET['msg'] === 1){
        $thong_bao = "Xóa thành công";
    }
}

//thông báo khi khóa thành công nhân viên
if(isset($_GET['khoa_nv']) && $_GET['khoa_nv'] == 1){
    $khoa_nv = "Khóa thành công nhân viên";
}

//thông báo khi mở khóa thành công nhân viên
if(isset($_GET['mo_khoa_nv']) && $_GET['mo_khoa_nv'] ==1){
    $mo_khoa_nv = "Mở khóa nhân viên thành công";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="noi_dung_dieu_huong">
        <?php if(!empty($thong_bao)) :?>
                <div class="alert alert-success"><?= $thong_bao ?></div>
        <?php endif; ?>

        <?php if(!empty($khoa_nv)) :?>
                <div id="tb_khoa_nv" class="alert alert-success"><?= $khoa_nv ?></div>
        <?php endif; ?>

        <?php if(!empty($mo_khoa_nv)) :?>
                <div id="tb_mo_khoa_nv" class="alert alert-success"><?= $mo_khoa_nv ?></div>
        <?php endif; ?>

        <div>
            <h2>Trang quản lý nhân viên</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" class="form-control mb-3" placeholder="Nhập tên nhân viên cần tìm..." name="tu_khoa" oninput="kiem_tra_tk()">
                <span id="err_tu_khoa"></span>
                <span style="color:red;"><?= $loi ?></span><br>
                <a href="?action=them_nhan_vien" class="btn btn-success mb-3">++Thêm </a>
            </form>
        </div>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Họ tên</th>
                <th>Năm sinh</th>
                <th>email</th>
                <th>Số điện thoại</th>
                <th>Trang thái</th>
                <th>Hình ảnh</th>
                <th>Hành động</th>
            </tr>

            <?php $i =1;
             foreach($danh_sach_NV as $ds):?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $ds->ten ?></td>
                    <td><?= $ds->ngay_sinh ?></td>
                    <td><?= $ds->email ?></td>
                    <td><?= $ds->sdt ?></td>
                    <td>
                        <?php if($ds->trang_thai ==1):?>
                            <p class="btn btn-outline-success">Đang hoạt động</p>
                        <?php else:?>
                            <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                        <?php endif;?>
                    </td>
                    <td>
                        <img src="<?= BASE_ASSETS_UPLOADS_IA.$ds->anh ?>" alt="" width="100">
                    </td>
                    <td>
                        <a href="?action=delete_admin&id=<?= $ds->id ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc là muốn xóa nhân viên này không?')">Xóa</a>

                        <?php  if($ds->trang_thai ==1):?>
                           <a href="?action=khoa_nhan_vien&id=<?= $ds->id ?>" class="btn btn-primary" onclick="return confirm('Bạn có chắc là muốn khóa nhân viên này không?')">Khóa</a>
                        <?php else:?>
                            <a href="?action=mo_khoa_nv&id=<?= $ds->id ?>" class="btn btn-dark" onclick="return confirm('Bạn có chắc là muốn mở khóa nhân viên này không?')">Mở Khóa</a>
                        <?php endif;?>

                        <a href="?action=chi_tiet_nhan_vien&id=<?= $ds->id ?>" class="btn btn-warning" >Xem chi tiết</a>
                    </td>
                </tr>
            <?php endforeach;?> 

        </table>
    </div>


<script>
    function kiem_tra_tk(){
        const tu_khoa = document.getElementsByClassName('.tu_khoa').value;
        //biến kiểm tra
        $kiem_tra = true;

        if(kiem_tra){
            document.querySelector("form").submit();
        }
    }

    let khoa_nv    = "<?= $khoa_nv ?>";
    let mo_khoa_nv = "<?= $mo_khoa_nv ?>";

    if(khoa_nv !==""){
        setTimeout(() => {
            document.getElementById('tb_khoa_nv').style.display = "none";
        },2000);
    }

    if(mo_khoa_nv !==""){
        setTimeout(() => {
            document.getElementById('tb_mo_khoa_nv').style.display = "none";
        },3000);
    }

    // xóa các biến thông báo
    if (window.location.search.includes('khoa_nv') || 
        window.location.search.includes('mo_khoa_nv') || 
        window.location.search.includes('msg')) {
            setTimeout(() => {
                const url = new URL(window.location);
                url.searchParams.delete('khoa_nv');
                url.searchParams.delete('mo_khoa_nv');
                url.searchParams.delete('msg');

                window.history.replaceState({}, document.title, url.pathname + url.search);
            }, 100);
    }
</script>
</body>
</html>