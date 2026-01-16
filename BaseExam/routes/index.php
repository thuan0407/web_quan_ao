<?php

$action = $_GET['action'] ?? '/';
$id = $_GET['id'] ?? '/';

match ($action) {
    '/'                     => (new DangNhap_DangKyController)->Giaodien(),

    //xử lý đăng nhập đăng ký
    'DangNhapAdmin'         => (new DangNhap_DangKyController)->DangNhapAdmin(),
    'DangNhapNguoiDung'     => (new DangNhap_DangKyController)->DangNhapNguoiDung(),
    'DangNhapGiaoHang'      => (new DangNhap_DangKyController)->DangNhapGiaoHang(),

};