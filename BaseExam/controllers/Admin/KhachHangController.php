<?php

class KhachHangController extends BaseController{
    public function quan_ly_tk_khach(){
        $loi ="";
        $ds_nguoi_dung = $this->nguoiDungModel->lay_tat();
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $tu_khoa = $_POST['tu_khoa'];
            $thung_chua =[];
            foreach($ds_nguoi_dung as $nguoi_dung){
                if(stripos($nguoi_dung->ten, $tu_khoa)!==false || stripos($nguoi_dung->email, $tu_khoa)!==false){
                    $thung_chua[] = $nguoi_dung; 
                }

                if(empty($thung_chua)){
                    $loi = "Không tìm thấy!";
                }else{
                    $ds_nguoi_dung = $thung_chua;
                }
            }
        }

        include './views/Admin/Quan_ly_tai_khoan/noi_dung.php';
    }

    //hàm khóa tài khoản người dùng
    public function khoa_tk($id){
        if($id){
            $trang_thai = 2;
            if($this->nguoiDungModel->trang_thai($id, $trang_thai)){
                $_SESSION['khoa_thanh_cong']="Khóa thành công tài khoản";
                header("Location:?action=quan_ly_tk_khach");
                exit();
            }
        }
    }

    //hàm mở tài khoản người dùng
    public function mo_khoa_tk($id){
        if($id){
            $trang_thai = 1;
            if($this->nguoiDungModel->trang_thai($id, $trang_thai)){
                $_SESSION['mo_khoa_thanh_cong']="Mở Khóa thành công tài khoản";
                header("Location:?action=quan_ly_tk_khach");
                exit();
            }
        }
    }

    public function chi_tiet_nguoi_dung($id){
        $nguoi_dung = $this->nguoiDungModel->lay_nguoi_dung($id);
        $dia_chi = $this->diaChiModel->lay_dia_chi_idnd($id);
        include './views/Admin/Quan_ly_tai_khoan/chi_tiet.php';
    }


}

    
?>