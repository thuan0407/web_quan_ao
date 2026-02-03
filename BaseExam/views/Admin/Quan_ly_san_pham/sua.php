<?php
require_once __DIR__ .'/../navbar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .khung{
            display: flex;
        }
        .nut{
            width:100%;
            display: flex;
        }
        .nut a, .nut button{
            width:50%;
            height:45px;
        }
        span{
            color:red;
            display: block;
        }
        .anh_them{
            display: flex;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">
        <h2>Chỉnh sửa thông tin</h2>
        <form action="" method="POST">

            <?php if($size_tt->trang_thai==1):?>
                <span class="btn btn-outline-success">Đang hoạt động</span>
            <?php else:?>
                <span class="btn btn-outline-danger">Ngưng hoạt động</span>
            <?php endif;?><br>

            <label for="">Size</label>
            <select name="id_size" id="id_size" class="form-control">
                <?php foreach($danh_sach_size as $ds):?>
                    <option value="<?= $ds->id ?>" <?= $size_tt->id_size == $ds->id ?'selected':'' ?>><?= $ds->ten ?></option>
                <?php endforeach;?>
            </select>

            <label for="">Giá</label>
            <input type="text" name="gia" id="gia" value="<?= $size_tt->gia ?>" id="" class="form-control mb-3">
            <span id="loi_gia"></span>

            <label for="">Số lượng</label>
            <input type="text" name="so_luong" id="so_luong" value="<?= $size_tt->so_luong ?>" id="" class="form-control mb-3">
            <span id="loi_so_luong"></span>

            <label for="">Thời gian</label>
            <input type="text" name="thoi_gian" id="thoi_gian" value="<?= $size_tt->thoi_gian ?>" id="" class="form-control mb-3" disabled >

            <div>
                <a href="?action=kich_co&id=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-dark">Quay lại</a>
                <button type="button" class="btn btn-success" onclick="kiem_tra()">Thay đổi</button>
            </div>
        </form>

    </div>

    <script>
        const id_size = document.getElementById("id_size")
        const gia = document.getElementById("gia")
        const so_luong = document.getElementById("so_luong")

        function kiem_tra(){
            let k_tra = true;
            if(gia.value.trim()==""){
                k_tra = false
                document.getElementById("loi_gia").innerHTML = "không được bỏ trống giá!";
            }else if(gia.value.trim()<0){
                k_tra = false
                document.getElementById("loi_gia").innerHTML = "Giá phải lớn hơn 0!";
            }else if(gia.value.trim()>11){
                k_tra = false
                document.getElementById("loi_gia").innerHTML = "Giá không được vượt quá 11 số!";
            }else if(isNaN(gia.value.trim())){
                k_tra = false
                document.getElementById("loi_gia").innerHTML = "không phải số";
            }

            if(so_luong.value.trim()==""){
                k_tra = false
                document.getElementById("loi_so_luong").innerHTML = "không được bỏ trống số lượng!";
            }else if(so_luong.value.trim()<0){
                k_tra = false
                document.getElementById("loi_so_luong").innerHTML = "Số lượng phải lớn hơn 0!";
            }else if(so_luong.value.trim()>11){
                k_tra = false
                document.getElementById("loi_so_luong").innerHTML = "số lượng không được vượt quá 11 số!";
            }else if(isNaN(so_luong.value.trim())){
                k_tra = false
                document.getElementById("loi_so_luong").innerHTML = "không phải số";
            }

            if(k_tra){
                document.querySelector("form").submit();
            }
        }

    </script>


</body>
</html>