<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <style>
            body{
                background-color: pink !important;
                width:100%;
                height:100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            form{
                border:1px solid transparent;
                padding:20px;
                width:500px;
                background-color: white;
                text-align: center;
                border-radius:5px !important;
            }
            input{
                display: block;
                width:300px;
                height:35px;
                border-radius:20px !important;
                margin:0 auto;
                padding-right: 40px; /* chừa chỗ cho icon mắt */
            }
            h1{
                color:pink !important;
                margin:20px !important;
            }
            a{
                text-decoration: none !important;
            }
            a:focus{
                cursor: pointer;
            }
            div{
                display: flex;
                justify-content: center;
                margin:5px 20px;
            }
            button{
                margin:20px !important;
            }
            .password-box{
                position: relative;
                margin: 0 auto;
            }

            .password-box input{
                width: 100%;
                height: 35px;
                border-radius: 20px;
                padding-right: 40px; /* chừa chỗ cho icon mắt */
            }

            .password-box span{
                position: absolute;
                right: 15px;
                top: 30%;
                transform: translateY(-50%);
                cursor: pointer;
                user-select: none;
            }
            span{
                cursor: pointer;
                color:red;
            }
        </style>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        <h1>Đăng ký</h1>
        <input type="ten" placeholder="Nhập tên" id="ten"  name="ten" class="form-control mb-3">
        <span id="loi_ten"></span>

        <input type="email" placeholder="Nhập email" id="email"  name="email" class="form-control mb-3">
        <span id="loi_email"></span>

        <div class="password-box">
            <input type="password" placeholder="Nhập mật khẩu" id="mat_khau" name="mat_khau" class="form-control mb-3">
            <span onclick="nhap()" id="mat">👁️</span>
        </div>
        <span id="loi_mat_khau"></span>

        <div class="password-box">
            <input type="password" placeholder="Nhập lại mật khẩu" id="nhap_lai_mat_khau" name="nhap_lai_mat_khau" class="form-control mb-3">
            <span onclick="nhap()" id="mat">👁️</span>
        </div>
        <span id="loi_nhap_lai_mat_khau"></span>

        <input type="file" placeholder="Nhập ảnh" id="anh" name="anh" class="form-control mb-3">
        <span id="loi_anh"></span>

        <input type="date" placeholder="ngày sinh" id="ngay_sinh" name="ngay_sinh" class="form-control mb-3">
        <span id="loi_ngay_sinh"></span>

        <select id="province" class="form-control mb-3" name="tinh">
        <option value="">Chọn tỉnh / thành</option>
        </select>
        <span id="loi_tinh"></span>

        <select id="ward" class="form-control mb-3" name="xa">
        <option value="">Chọn xã / phường</option>
        </select>
        <span id="loi_xa"></span>

        <input type="text" class="form-control mb-3" placeholder="Số nhà, tên đường" name="duong_so_nha" id="street" />
        <span id="loi_duong_so_nha"></span>

        <div>
            <a href="?action=DangNhapNguoiDung">Đăng Nhập</a>
        </div>

        <button type="button" name="dangKy" onclick="kiem_tra()" class="btn btn-primary mb-3">Đăng ký</button>
    </form>
</body>
</html>
<script>
    function nhap(){
        const pass = document.getElementById('password');
        const mat  = document.getElementById('mat');
        if(pass.type =="password"){
            pass.type = "text";
            mat.innerHTML ='🙈';
        }else{
             pass.type = "password";
             mat.innerHTML ='👁️';

        }
    }


    //hàm kiểm tra trước khi đăng ký
    function kiem_tra(){
        const ten               = document.getElementById("ten").value.trim();
        const mat_khau          = document.getElementById("mat_khau").value.trim();
        const nhap_lai_mat_khau = document.getElementById("nhap_lai_mat_khau").value.trim();
        const email             = document.getElementById("email").value.trim();
        const anh               = document.getElementById("anh").value.trim();
        const ngay_sinh         = document.getElementById("ngay_sinh").value.trim();
        const tinh              = document.getElementById("province").value.trim();
        const xa                = document.getElementById("ward").value.trim();
        const duong_so_nha      = document.getElementById("street").value.trim();

        //xóa thông báo lỗi
        document.querySelectorAll("span[id^='loi_']").forEach(span=>{
            span.innerHTML = "";
        });
        let k_tra = true;

        if(ten===""){document.getElementById("loi_ten").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(mat_khau===""){
            document.getElementById("loi_mat_khau").innerHTML="Không được bỏ trống"; k_tra = false;
        }else if(mat_khau.length<6){
            document.getElementById("loi_mat_khau").innerHTML="Mật khẩu ít nhất 6 ký tự"; k_tra = false;
        }
        if(nhap_lai_mat_khau===""){
            document.getElementById("loi_nhap_lai_mat_khau").innerHTML="Không được bỏ trống"; k_tra = false;
        }else if(nhap_lai_mat_khau !== mat_khau){
            document.getElementById("loi_nhap_lai_mat_khau").innerHTML="Mật khẩu không trùng nhau!"; k_tra = false;
        }
        if(email===""){document.getElementById("loi_email").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(anh===""){document.getElementById("loi_anh").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(ngay_sinh===""){document.getElementById("loi_ngay_sinh").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(tinh===""){document.getElementById("loi_tinh").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(xa===""){document.getElementById("loi_xa").innerHTML="Không được bỏ trống"; k_tra = false;}
        if(duong_so_nha===""){document.getElementById("loi_duong_so_nha").innerHTML="Không được bỏ trống"; k_tra = false;}

        if(k_tra){
            console(email,ten,ngay_sinh,anh,xa,tinh,duong_so_nha,mat_khau,mat_khau_nhap_lai);
        }
    }


    
</script>

<!-- lấy thông tin xã tỉnh -->
<script>
let data = [];

fetch('./data.json')
  .then(res => res.json())
  .then(json => {
    data = json;
    loadProvinces();
  });

function loadProvinces() {
  const provinceSelect = document.getElementById('province');
  data.forEach(p => {
    provinceSelect.innerHTML +=
      `<option value="${p.Id}">${p.Name}</option>`;
  });
}

document.getElementById('province').addEventListener('change', function () {
  const province = data.find(p => p.Id === this.value);
  const wardSelect = document.getElementById('ward');

  wardSelect.innerHTML = '<option value="">Chọn xã / phường</option>';

  if (!province) return;

  // gom tất cả xã của các huyện
  const wards = province.Districts.flatMap(d => d.Wards);

  wards.forEach(w => {
    wardSelect.innerHTML +=
      `<option value="${w.Id}">${w.Name}</option>`;
  });
});
</script>