<?php
class DangNhap_DangKyController extends BaseController{
    public function Giaodien(){
        include 'views/GiaoDien.php';
    }

    public function DangNhapAdmin(){
        include 'views/Admin/DangNhap.php';
    }

    public function DangNhapNguoiDung(){
        include 'views/NguoiDung/DangNhap.php';
    }

    public function DangNhapGiaoHang(){
        include 'views/GiaoHang/DangNhap.php';
    }
}