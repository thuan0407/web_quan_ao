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
            $mat_khau  = password_hash($_POST['mat_khau'], PASSWORD_DEFAULT);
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
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email    = $_POST['email'];
            $mat_khau = $_POST['mat_khau'];
            $tim_thay = false;

            $ds_nguoi_dung = $this->nguoiDungModel->lay_tat();

            foreach($ds_nguoi_dung as $nd){
                if($nd->email === $email){
                    $tim_thay = true;

                    if($nd->trang_thai != 1){
                        echo "<script>alert('Tài khoản đã bị khóa!')</script>";
                        break;
                    }

                    if(password_verify($mat_khau, $nd->mat_khau)){
                        $_SESSION['nguoi_dung'] = [
                            'id'            => $nd->id,
                            'ten'           => $nd->ten,
                            'anh'           => $nd->anh,
                            'email'         => $nd->email,
                            'so_dien_thoai' => $nd->so_dien_thoai
                        ];

                        header("Location:?action=trang_chu");
                        exit();
                    } else {
                        echo "<script>alert('Mật khẩu không đúng')</script>!";
                    }
                    break; // QUAN TRỌNG
                }
            }

            if(!$tim_thay){
                echo "<script>alert('Email không tồn tại')</script>";
            }
        }

        include 'views/NguoiDung/DangNhap.php';
    }

    //hàm đăng ký
    public function DangKyNguoiDung(){
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $ten          = $_POST['ten'];
            $email        = $_POST['email'];
            $mat_khau     = password_hash($_POST['mat_khau'], PASSWORD_DEFAULT);   //mã hóa mật khẩu
            $ngay_sinh    = $_POST['ngay_sinh'];
            $tinh         = $_POST['tinh'];
            $xa           = $_POST['xa'];
            $duong_so_nha = $_POST['duong_so_nha'];
            $so_dien_thoai= $_POST['sdt'];

            // toàn bộ email của người dùng
            $ds_email = $this->nguoiDungModel->lay_email();
            foreach($ds_email as $key=>$mail){
                if($mail === $email){
                    echo "<script>alert('Email đã tồn tại không thể đăng ký bằng email này!')</script>";
                    exit();
                }else{
                    $anh           = upload_file('ImgAvatar', $_FILES['anh']);
                    $trang_thai    = 1;
                    $vip           = 0;
                    $id_nguoi_dung = $this->nguoiDungModel->them($ten, $email, $mat_khau, $anh, $ngay_sinh, $trang_thai, $vip, $so_dien_thoai);

                    if($id_nguoi_dung){
                        if($this->diaChiModel->them($id_nguoi_dung, $tinh, $xa, $duong_so_nha)){
                            $_SESSION['thong_bao']="Tạo tài khoản thành công";
                            header("Location:?action=DangKyNguoiDung");
                            exit();
                        }else{
                            echo "<script>alert('Tạo đại chỉ thất bại!')</script>";
                        }
                    }else{
                        echo "<script>alert('Tạo người dùng thất bại!')</script>";
                    }
                    
                }
            }

           
           
            
        }
        include 'views/NguoiDung/Dang_Ky.php';
    }

    public function DangNhapGiaoHang(){
        include 'views/GiaoHang/DangNhap.php';
    }
}