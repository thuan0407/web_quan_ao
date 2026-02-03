<?php
require_once __DIR__ . '/../controllers/BaseController.php';
require_once __DIR__ . '/../controllers/Admin/AdminController.php';
require_once __DIR__ . '/../controllers/Admin/SanPhamController.php';
require_once __DIR__ . '/../controllers/Admin/KhachHangController.php';

require_once __DIR__ . '/../controllers/GiaoHang/GiaoHangController.php';
require_once __DIR__ . '/../controllers/NguoiDung/NguoiDungController.php';

$action = $_GET['action'] ?? '/';
$id = $_GET['id'] ?? null;
$id_sp = $_GET['id_sp'] ?? null;
$id_k  = $_GET['id_k'] ?? null;

match ($action) {
    '/'                     => (new DangNhap_DangKyController)->Giaodien(),

    //xử lý đăng nhập đăng ký
    'DangNhapAdmin'         => (new DangNhap_DangKyController)->DangNhapAdmin(),
    'DangKyAdmin'           => (new DangNhap_DangKyController)->DangKyAdmin(),

    'DangNhapNguoiDung'     => (new DangNhap_DangKyController)->DangNhapNguoiDung(),
    'DangKyNguoiDung'       => (new DangNhap_DangKyController)->DangKyNguoiDung(),
    
    'DangNhapGiaoHang'      => (new DangNhap_DangKyController)->DangNhapGiaoHang(),

    //admin 
         //quản lý nhân viên
            'HomeAdmin'             => (new AdminController)->HomeAdmin(),
            'quan_ly_nhan_vien'     => (new AdminController)->quan_ly_nhan_vien(),
            'delete_admin'          => (new AdminController)->delete_admin($id),
            'them_nhan_vien'        => (new AdminController)->them_nhan_vien(),
            'chi_tiet_nhan_vien'    => (new AdminController)->chi_tiet_nhan_vien($id),
            'khoa_nhan_vien'        => (new AdminController)->khoa_nhan_vien($id),
            'mo_khoa_nv'            => (new AdminController)->mo_khoa_nv($id),

        //quản lý danh mục
            'quan_ly_danh_muc'      => (new AdminController)->quan_ly_danh_muc(),
            'sua_danh_muc'          => (new AdminController)->sua_danh_muc($id),
            'xoa_danh_muc'          => (new AdminController)->xoa_danh_muc($id),
            'khoa_danh_muc'         => (new AdminController)->khoa_danh_muc($id),
            'mo_khoa_danh_muc'      => (new AdminController)->mo_khoa_danh_muc($id),

        //quản lý sản phẩm
            'quan_ly_san_pham'      => (new SanPhamController)->quan_ly_san_pham(),
            'khoa_sp'               => (new SanPhamController)->khoa_sp($id),
            'mo_khoa_sp'            => (new SanPhamController)->mo_khoa_sp($id),
            'chi_tiet_sp'           => (new SanPhamController)->chi_tiet_sp($id),
            'them_san_pham'         => (new SanPhamController)->them_san_pham(),
            'xoa_san_pham'          => (new SanPhamController)->xoa_san_pham($id),
            'mau'                   => (new SanPhamController)->mau($id),
            'kich_co'               => (new SanPhamController)->kich_co($id,$id_sp),
            'xoa_size_tt'           => (new SanPhamController)->xoa_size_tt($id,$id_k,$id_sp),
            'khoa_tt_size'          => (new SanPhamController)->khoa_tt_size($id,$id_k,$id_sp),
            'mo_khoa_tt_size'       => (new SanPhamController)->mo_khoa_tt_size($id,$id_k,$id_sp),
            'sua_tt_size'           => (new SanPhamController)->sua_tt_size($id,$id_k,$id_sp),
            'xoa_mau'               => (new SanPhamController)->xoa_mau($id_k, $id_sp),

        //quản lý tài khoản khách hàng
            'quan_ly_tk_khach'       => (new KhachHangController)->quan_ly_tk_khach(),
            'khoa_tk'                => (new KhachHangController)->khoa_tk($id),
            'mo_khoa_tk'             => (new KhachHangController)->mo_khoa_tk($id),
            'chi_tiet_nguoi_dung'    => (new KhachHangController)->chi_tiet_nguoi_dung($id),
        

            

    //người dùng  
        'trang_chu'            => (new NguoiDungController)->trang_chu(),



    //giao hàng

};