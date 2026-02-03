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
        }
        .anh_them{
            display: flex;
            width:100%;
            justify-content: center;
            align-items: center;
        }
        .anh_them input{
            width:100%;
            height:50px;
            margin-left:50px;
        }
        .anh_them a{
            padding:50px;
            margin:0px 10px;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">

    <?php if(isset($_SESSION['thong_bao'])):?>
        <div class="alert alert-success" id="thong_bao"><?= $_SESSION['thong_bao'] ?></div>
        <?php unset($_SESSION['thong_bao'])?>
    <?php endif;?>

    <?php if(isset($_SESSION['tb_thanh_cong'])):?>
        <div class="alert alert-success" id="tb_xoa"><?= $_SESSION['tb_thanh_cong'] ?></div>
        <?php unset($_SESSION['tb_thanh_cong'])?>
    <?php endif;?>

    <?php if(isset($_SESSION['thong_bao_khoa'])):?>
        <div class="alert alert-success" id="khoa"><?= $_SESSION['thong_bao_khoa'] ?></div>
        <?php unset($_SESSION['thong_bao_khoa'])?>
    <?php endif;?>

    <?php if(isset($_SESSION['thong_bao_mo_khoa'])):?>
        <div class="alert alert-success" id="mo_khoa"><?= $_SESSION['thong_bao_mo_khoa'] ?></div>
        <?php unset($_SESSION['thong_bao_mo_khoa'])?>
    <?php endif;?>

    <?php if(!empty($_SESSION['xoa_mau_loi'])):?>
        <div id="xoa_mau_loi" class="alert alert-danger"><?= $_SESSION['xoa_mau_loi'] ?></div>
        <?php unset($_SESSION['xoa_mau_loi']) ?>
    <?php endif ;?>

        <form method="POST" enctype="multipart/form-data">
                <div id="khung">
                    <h2><?= $mau_da_chon->ten ?></h2>
                    <div class="anh_them">
                        <a href="?action=xoa_mau&id_k=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc là muốn xóa màu này không?')">Xóa</a>
                        <img src="<?= BASE_ASSETS_UPLOADS_IA.$mau_da_chon->anh ?>" alt="" width="150" class=" mb-3">
                        <div>
                            <input type="text" class="form-control mb-3" placeholder="Nhập tên màu" name="ten_mau" value="<?= $mau_da_chon->ten ?>">
                            <input type="file" class="form-control mb-3" name="anh_mau">
                        </div>
                        
                    </div>
                    
                </div>
                <button class="btn btn-success mb-3" type="button" onclick="them()">Thêm</button>

                <div class="nut">
                    <a href="?action=mau&id=<?= $id_sp ?>" class="btn btn-dark">Quay lại</a>
                    <button type="button" class="btn btn-primary mb-3" onclick="kiem_tra()">Lưu</button>
                </div>
        </form>

        <table class="table table-hover">
            <tr>
                <th>STT</th>
                <th>Size</th>
                <th>Số lượng</th>
                <th>Trang thái</th>
                <th>Giá</th>
                <th>Thời gian tạo</th>
                <th>Hành động</th>
            </tr>

            <?php foreach($danh_sach_size_thoc_mau as $key=>$ds_size):?>
                <tr>
                    <td><?= $key+1 ?></td>
                    <td>
                        <?php foreach($danh_sach_size as $size):?>
                            <?php if($ds_size->id_size == $size->id):?>
                                <p><?= $size->ten ?></p>
                            <?php endif;?>
                        <?php endforeach;?>
                    </td>
                    <td><?= $ds_size->so_luong?></td>
                    <td>
                        <?php if($ds_size->trang_thai == 1):?>    
                            <p class="btn btn-outline-success">Đang hoạt động</p>
                        <?php else:?>
                            <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                        <?php endif;?>    
                    </td>
                    <td><?= number_format($ds_size->gia,'0',',','.') ?> VND</td>
                    <td><?= $ds_size->thoi_gian?></td>
                    <td>
                        <a href="?action=xoa_size_tt&id=<?= $ds_size->id ?>&id_k=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc là muốn xóa không?')">xóa</a>
                        <a href="?action=sua_tt_size&id=<?= $ds_size->id ?>&id_k=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-warning">Sửa</a>

                        <?php if($ds_size->trang_thai ==1):?>
                             <a href="?action=khoa_tt_size&id=<?= $ds_size->id ?>&id_k=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-dark" onclick="return confirm('Bạn có chắc là muốn khóa không?')">khóa</a>
                        <?php else:?>
                             <a href="?action=mo_khoa_tt_size&id=<?= $ds_size->id ?>&id_k=<?= $id_mau ?>&id_sp=<?= $id_sp ?>" class="btn btn-primary" onclick="return confirm('Bạn có chắc là muốn nở khóa không?')">Mở khóa</a>
                        <?php endif;?>
                    </td>
                </tr>
            <?php endforeach;?>
        </table>

    </div>

<script>

    //hàm xử lý kiểm tra giá trị của các ô input
    function kiem_tra(){
        //xóa thông báo lỗi
        document.querySelectorAll("span").forEach((span)=>{
            span.innerHTML = "";
        })

        // biến kiểm tra
        let k_tra = true;
        document.querySelectorAll(".id_size").forEach(input=>{
            if(!input.value.trim()){
                k_tra = false
                input.insertAdjacentHTML("afterend", "<span class='loi'>Chưa chọn size</span>");
            }
        })
        document.querySelectorAll(".gia").forEach(input=>{
            if(input.value.trim()==""){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>Không được bỏ trống giá</span>")
            }else if(input.value.trim() <0){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>Giá không được nhỏ hơn 0</span>")
            }else if(isNaN(input.value.trim())){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>Không phải là số</span>")
            }else if(input.value.length >11){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>không được vượt quá 11 số</span>")
            }
        })
        document.querySelectorAll(".so_luong").forEach(input=>{
            if(!input.value.trim()){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>Không được bỏ trống số lượng</span>")
            }else if(input.value.trim() <0){
                k_tra = false
                input.insertAdjacentHTML("afterend", "<span class='loi'>Số lượng phải lớn hơn 0</span>")
            }else if(isNaN(input.value.trim())){
                k_tra = false
                input.insertAdjacentHTML("afterend","<span class='loi'>Không phải là số</span>")
            }
        })

        //nếu hợp lệ sẽ được gửi lên controller
        if(k_tra){
            document.querySelector("form").submit()
        }
    }

    //hàm xử lý thêm
    const khung = document.getElementById("khung");
    function them(){
        const div = document.createElement("div");
        div.innerHTML = `
           <table class="table talbe-hover">
                <tr>
                    <th>Size</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                </tr>
                <tr>
                    <td>
                        <select name="id_size[]" id="" class="form-control id_size" required>
                            <option value="" disabled selected>--Chọn size--</option>
                            <?php foreach($danh_sach_size as $key=>$ds_s):?>
                                <option value="<?= $ds_s->id ?>"><?= $ds_s->ten ?></option>
                            <?php endforeach;?>
                        </select>
                    </td>
                    <td><input type="text" class="form-control gia" name="gia[]" id="" required></td>
                    <td><input type="text" class="form-control so_luong" name="so_luong[]" id="" required></td>
                </tr>
            </table>
            <button class="btn btn-danger mb-3" type="button" onclick="this.parentElement.remove()">Xóa</button>
        `;
        div.style.display = "flex";
        khung.appendChild(div);
    }

    //thông báo khi thêm hành công
    const thong_bao = document.getElementById("thong_bao")
    if(thong_bao){
        setTimeout(()=>{
            document.getElementById("thong_bao").style.display = "none";
        },3000)
    }

    //thông báo xóa thành công
    const tb_xoa = document.getElementById("tb_xoa")
    if(tb_xoa){
        setTimeout(()=>{
            document.getElementById("tb_xoa").style.display = "none";
        },3000)
    }

    //thông báo khóa
    const khoa = document.getElementById("khoa")
    if(khoa){
        setTimeout(()=>{
            document.getElementById("khoa").style.display = "none";
        },3000)
    }

    //thông báo mở khóa
    const mo_khoa = document.getElementById("mo_khoa")
    if(mo_khoa){
        setTimeout(()=>{
            document.getElementById("mo_khoa").style.display = "none";
        },3000)
    }

    //ngắt thông báo sau 5 giây
    const xoa_mau_loi = document.getElementById("xoa_mau_loi")
    if(xoa_mau_loi){
        setTimeout(()=>{
            xoa_mau_loi.style.display = "none";
        },5000)
    }
</script>

</body>
</html>