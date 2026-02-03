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
            align-items: center;
        }
        .thong_tin{
            text-align: center;
        }
        label{
            border:1px solid black;
            padding:30px 40px;
            border-radius: 10px;
            border:pink;
            box-shadow: 2px 2px 2px pink;
            margin:20px;
            transition: transform 0.3s ease;
        }
        label:hover{
            background-color: pink;
            color: white;
            transform: scale(1.2);
        }
        p{
            height: 50px;
            transition: transform 0.3s ease;
        }
        p:hover{
            transform: scale(1.2);
        }
    </style>

</head>
<body>
    <div class="noi_dung_dieu_huong">
        <h2>Trang chi tiết khách hàng</h2>
        <a href="?action=quan_ly_tk_khach" class="btn btn-dark">Quay lại</a>
        <div class="khung">
            
            <label for=""><img src="<?= BASE_ASSETS_UPLOADS_IA.$nguoi_dung->anh ?>" alt="" width="300"></label>

            <div class="thong_tin">
                <?php if($nguoi_dung->trang_thai ==1):?>
                    <p class="btn btn-outline-success">Đang hoạt động</p>
                <?php else:?>
                    <p class="btn btn-outline-danger">Ngưng hoạt động</p>
                <?php endif;?>
            
                <label for="">Email: <?= $nguoi_dung->email ?></label>
                
                <label for="">Tên: <?= $nguoi_dung->ten ?></label>
            
                <label for="">Vip: <?= $nguoi_dung->vip ?></label>
            
                <label for="">Ngày sinh: <?= $nguoi_dung->ngay_sinh ?></label>
            
                <label>Tỉnh: 
                    <span class="tinh" data-id="<?= htmlspecialchars($dia_chi->tinh) ?>">
                        Đang tải...
                    </span>
                </label>

                <label>Xã: 
                    <span class="xa" data-id="<?= htmlspecialchars($dia_chi->xa) ?>">
                        Đang tải...
                    </span>
                </label>

                <label>Đường / số nhà: <?= htmlspecialchars($dia_chi->duong_so_nha) ?></label>

            </div>

        </div>

    </div>
    
    <script>
        let data = [];

        fetch('./data.json')
        .then(res => res.json())
        .then(json => {
            data = json;
            hienThiDiaChi();
        });

        function timTenTinh(idTinh){
            const tinh = data.find(p => p.Id == idTinh);
            return tinh ? tinh.Name : '';
        }

        function timTenXa(idXa){
            for(const tinh of data){
                for(const huyen of tinh.Districts){
                    const xa = huyen.Wards.find(w => w.Id == idXa);
                    if(xa) return xa.Name;
                }
            }
            return '';
        }

        function hienThiDiaChi(){
            const tinhEl = document.querySelector('.tinh');
            const xaEl   = document.querySelector('.xa');

            if(tinhEl){
                tinhEl.innerText = timTenTinh(tinhEl.dataset.id) || 'Không rõ tỉnh';
            }

            if(xaEl){
                xaEl.innerText = timTenXa(xaEl.dataset.id) || 'Không rõ xã';
            }
        }
    </script>
</body>
</html>