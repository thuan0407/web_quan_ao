<?php

class DangNhap_DangKyController extends BaseController{
    public function Giaodien(){
        include 'views/GiaoDien.php';
    }

    public function DangNhapAdmin(){
        $list_admin = $this->adminModel->lay_het();
        if(isset($_POST['dangNhap'])){
            $email    = $_POST['email'];
            $mat_khau = $_POST['mat_khau'];

            $check = false;
            if(empty($email) || empty($mat_khau)){
                echo "<script>alert('Không được bỏ trống dữ liệu')</script>";
            }else{
                 foreach($list_admin as $li){
                 if($email == $li->email && $mat_khau == $li->mat_khau){
                    $_SESSION['admin']=[
                        'id'    =>$li->id,
                        'ten'   =>$li->ten,
                        'anh'   =>$li->anh,
                        'quyen' =>$li->quyen,
                        'email' =>$li->email
                    ];
                    $check=true;
                    echo "<script>alert('đăng nhập thành công')</script>";
                    header("Location:?action=HomeAdmin");
                    exit();
                }
            }

            if(!$check){
                echo "<script>alert('Mật khẩu hoặc email bị sai')</script>";
            }
            }

        }
        include 'views/Admin/DangNhap.php';
    }

    public function DangKyAdmin(){
        $list_admin = $this->adminModel->lay_het();
        if(isset($_POST['dangKy'])){
            $check =true;
            $email     = $_POST['email'];
            $ten       = $_POST['ten'];
            $mat_khau  = $_POST['mat_khau'];
            $ngay_sinh = $_POST['ngay_sinh'];
            if(!isset($_FILES['anh']) || $_FILES['anh']['error'] === UPLOAD_ERR_NO_FILE){
                echo "<script>alert('Không được bỏ trống ảnh')</script>";
                $check =false;
            }

            if(empty($email) || empty($mat_khau) || empty($ngay_sinh) || empty($anh) || empty($ten)){
                echo "<script>alert('Đang có dự liệu bị trống')</script>";
                $check = false;
            }else if(strlen($mat_khau)<6){
                echo "<script>alert('Mật khẩu phải lớn hơn 6 ký tự')</script>";
                $check = false;
            }

            if($check){
                $anh       = upload_file('ImgAvatar',$_FILES['anh']);
            }

        }
        include 'views/Admin/DangKy.php';
    }





    public function DangNhapNguoiDung(){
        include 'views/NguoiDung/DangNhap.php';
    }

    public function DangKyNguoiDung(){
        include 'views/NguoiDung/Dang_Ky.php';
    }

    public function DangNhapGiaoHang(){
        include 'views/GiaoHang/DangNhap.php';
    }
}