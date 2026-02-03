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
            display: grid;
            max-width: 100%;
            gap:10px;
            grid-template-columns: repeat(3,1fr);
        }
        .muc{
            margin:10px;
        }
        .muc_nho{
            display: flex;
            align-items: center;
        }
        .muc_nho img{
            margin:5px;
        }
        .muc_nho button{
            width:50px;
            height:50px;
            margin:5px;
        }
        span{
            color:red;
        }
        textarea{
            height: 500px;
            resize: none;
        }
    </style>
</head>
<body>
    <div class="noi_dung_dieu_huong">

    <!-- // thông thành công cập nhật sản phẩm -->
    <?php if(!empty($_SESSION['thanh_cong'])):?>
        <div id="thong_bao" class="alert alert-success"><?= $_SESSION['thanh_cong'] ?></div>
        <?php unset($_SESSION['thanh_cong']) ?>
    <?php endif ;?>

    <?php if(!empty($_SESSION['that_bai'])):?>
        <div id="thong_bao_tb" class="alert alert-danger"><?= $_SESSION['that_bai'] ?></div>
        <?php unset($_SESSION['that_bai']) ?>
    <?php endif ;?>


        <h2>Quản lý sản phẩm (chi tiết)</h2>

        <!-- bắt đầu form -->
        <form method="POST" enctype="multipart/form-data">
            <div class="khung">
                <!-- bắt đầu nội dung sản phẩm -->
                <div class="muc">

                    <label for="">Ảnh đại diện</label>
                    <img src="<?= BASE_ASSETS_UPLOADS_IA.$san_pham->anh ?>" alt="" width="300" >
                    <input type="file" class="form-control mb-3" id="anh" name="anh_san_pham">
                    <br>

                    <label for="">Tên sản phẩm</label>
                    <span id="loi_ten"></span>
                    <input type="text" value="<?= $san_pham->ten ?>" class="form-control mb-3" id="ten" name="ten">

                    <?php if($san_pham->trang_thai ==1):?>
                        <p class="btn btn-outline-success">Đang hoạt động</p>
                    <?php else:?>
                        <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                    <?php endif;?><br>

                    <label for="">giảm giá</label>
                    <span id="loi_giam_gia"></span>
                    <input type="text" value="<?= $san_pham->giam_gia ?>" class="form-control mb-3" id="giam_gia" name="giam_gia">

                    <label for="">danh mục sản phẩm</label>
                    <select name="id_danh_muc" id="id_danh_muc" class="form-control mb-3">
                        <?php foreach($danh_muc_sp as $dm):?>
                            <option value="<?= $dm->id ?>" <?= $dm->id == $san_pham->id_danh_muc? 'selected':'' ?>><?= $dm->ten ?></option>
                        <?php endforeach;?>
                    </select>

                    <label for="">Mô tả</label>
                    <span id="loi_mo_ta"></span>
                    <textarea 
                        name="mo_ta" id="mo_ta" class="form-control mb-3"><?= htmlspecialchars($san_pham->mo_ta ?? '') ?>
                    </textarea>
                </div>
                <!-- kết thúc nội dung sẩn phẩm -->

                <!-- bắt đầu ambum ảnh -->
                <div class="muc">
                    <div id="muc_anh_con">
                        <h3>Ambum ảnh</h3>
                            <?php foreach($ds_abum_anh as $anh):?>
                                <div class="muc_nho" >
                                    <img src="<?= BASE_ASSETS_UPLOADS_ISP.$anh ?>" alt="" width="100">
                                    <input type="hidden" name="anh_hien_tai[]" value="<?= $anh ?>">
                                    <button class="btn btn-danger" onclick="this.parentElement.remove()" type="button">X</button>
                                </div>
                            <?php endforeach;?>
                    </div>
                    <button type="button" class="btn btn-success mb-3" onclick="them_anh()">+Thêm</button>
                </div>
                <!-- kết thúc anbum ảnh -->

                <!-- bắt đầu ambum video -->
                <div class="muc_video" id="muc_video">
                    <div id="muc_video_con">
                        <h3>Ambum Video</h3>
                        <?php if(!empty($ds_abum_video)): ?>
                        <?php foreach($ds_abum_video as $video): ?>
                            <div>
                                <!-- Hiển thị video từ URL hoặc cơ sở dữ liệu -->
                                <video width="500" controls>
                                    <source src="<?= BASE_ASSETS_UPLOADS_VI . $video ?>" type="video/mp4">
                                </video><br>
                                <input type="hidden" name="video_hien_tai[]" value="<?= $video ?>">
                                <button type="button" class="btn btn-danger mb-3" onclick="this.parentElement.remove()">X</button>
                                <br>
                            </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-success mb-3" onclick="them_video()">+Thêm</button>
                </div>
                <!-- kết thúc ambum video -->

            </div>

            <div class="nut">
                <a href="?action=quan_ly_san_pham" class="btn btn-dark">Quay lại</a>
                <button type="button" class="btn btn-success" onclick="kiem_tra()" name="them">Thay đổi</button>
            </div>
        </form>
        <!-- kết thúc form -->

    </div>

    <script>
        // thông báo
        const tb_khoa_sp = document.getElementById("khoa_sp");
        if(tb_khoa_sp){
            setTimeout(()=>{
                tb_khoa_sp.style.display = "none";
            },3000);
        }

        const tb_mo_khoa_sp = document.getElementById("mo_khoa_sp");
        if(tb_mo_khoa_sp){
            setTimeout(()=>{
                tb_mo_khoa_sp.style.display = "none";
            },3000);
        }

        //hàm thêm ảnh
        function them_anh(){
            const muc_anh_con = document.getElementById("muc_anh_con");
            const div = document.createElement("div");
            div.innerHTML = `
                <div class="muc_nho">
                    <input type="file" class="form-control mb-3 abum_anh" name="anh_moi[]"><br>
                    <button class="btn btn-danger" onclick="this.parentElement.remove()" type="button">X</button>
                </div>
            `;
            div.style.display = "flex";
            muc_anh_con.appendChild(div);
        }

        function them_video(){
            const muc_video_con = document.getElementById("muc_video_con");
            const div = document.createElement("div");
            div.innerHTML = `
                <div class="muc_nho">
                    <input type="file" class="form-control mb-3 abum_video" accept="video/*" name="video_moi[]"><br>
                    <button class="btn btn-danger" onclick="this.parentElement.remove()" type="button">X</button>
                </div>
            `;
            div.style.display = "flex";
            muc_video_con.appendChild(div);
        }

        // Hàm kiểm tra form
        function kiem_tra() {
            let k_tra = true;  // Biến kiểm tra

            const ten = document.getElementById("ten");
            const giam_gia = document.getElementById("giam_gia");
            const mo_ta = document.getElementById("mo_ta");

            // Xóa thông báo lỗi
            document.querySelectorAll("span").forEach(span => {
                span.innerHTML = "";
            });

            // Kiểm tra tên sản phẩm
            if (!ten.value.trim()) {
                k_tra = false;
                document.getElementById("loi_ten").innerHTML = "Không được bỏ trống tên sản phẩm";
            }

            // Kiểm tra giá sản phẩm
            if (giam_gia.value.trim() == "") {
                k_tra = false;
                document.getElementById("loi_giam_gia").innerHTML = "Không được bỏ trống giá";
            } else if (isNaN(giam_gia.value.trim())) {
                k_tra = false;
                document.getElementById("loi_giam_gia").innerHTML = "Lỗi: Không phải là số";
            } else if (giam_gia.value.trim() < 0) {
                k_tra = false;
                document.getElementById("loi_giam_gia").innerHTML = "Lỗi: Giá không được nhỏ hơn 0";
            } else if (giam_gia.value.length > 11) {
                k_tra = false;
                document.getElementById("loi_giam_gia").innerHTML = "Lỗi: Giá không được lớn hơn 11 số";
            }

            // Kiểm tra mô tả
            if (mo_ta.value.trim() == "") {
                k_tra = false;
                document.getElementById("loi_mo_ta").innerHTML = "Không được bỏ trống mô tả";
            }

            // Kiểm tra album ảnh
            document.querySelectorAll(".abum_anh").forEach(input => {
                if (input.files.length === 0) {  // Kiểm tra nếu không có ảnh nào được chọn
                    k_tra = false;
                    input.insertAdjacentHTML("afterend", "<span class='loi'>Không được bỏ trống</span>");
                }
            });

            // Kiểm tra album video
            document.querySelectorAll(".abum_video").forEach(input => {
                if (input.files.length === 0) {  // Kiểm tra nếu không có video nào được chọn
                    k_tra = false;
                    input.insertAdjacentHTML("afterend", "<span class='loi'>Không được bỏ trống</span>");
                }
            });

            // Nếu tất cả đều hợp lệ thì submit form
            if (k_tra) {
                document.querySelector("form").submit();
            }
        }

        //ngắt thông báo sau 3 giây
        const thong_bao = document.getElementById("thong_bao")
        if(thong_bao){
            setTimeout(()=>{
                thong_bao.style.display = "none";
            },3000)
        }

        //ngắt thông báo sau 3 giây
        const thong_bao_tb = document.getElementById("thong_bao_tb")
        if(thong_bao_tb){
            setTimeout(()=>{
                thong_bao_tb.style.display = "none";
            },3000)
        }




       
    </script>

</body>
</html>