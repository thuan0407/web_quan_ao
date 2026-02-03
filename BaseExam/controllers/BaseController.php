<?php

class BaseController
{
    // Admin & User
    protected $adminModel;
    protected $nguoiDungModel;

    // Sản phẩm
    protected $danhMucModel;
    protected $sanPhamModel;
    protected $mauModel;
    protected $sizeModel;
    protected $sizeChiTietModel;
    protected $anhModel;
    protected $videoModel;

    // Đơn hàng
    protected $gioHangModel;
    protected $hoaDonModel;
    protected $hoaDonChiTietModel;
    protected $thanhToanModel;
    protected $giaoHangModel;

    // Tương tác
    protected $binhLuanModel;
    protected $danhGiaHangModel;
    protected $lienHeModel;

    // Giảm giá
    protected $giamGiaModel;
    protected $giamGiaNguoiDungModel;

    // Địa chỉ
    protected $diaChiModel;
    protected $chiTietQuanHuyenModel;
    protected $chiTietXaModel;
    protected $chiTietSoNhaDuongModel;

    public function __construct()
    {
        // Admin & User
        $this->adminModel       = new AdminModel();
        $this->nguoiDungModel   = new NguoiDungModel();

        // Sản phẩm
        $this->danhMucModel       = new DanhMucModel();
        $this->sanPhamModel       = new SanPhamModel();
        $this->mauModel           = new MauModel();
        $this->sizeModel          = new SizeModel();
        $this->sizeChiTietModel   = new SizeChiTietModel();
        $this->anhModel           = new AnhModel();
        $this->videoModel         = new VideoModel();

        // Đơn hàng
        $this->gioHangModel         = new GioHangModel();
        $this->hoaDonModel          = new HoaDonModel();
        $this->hoaDonChiTietModel   = new HoaDonChiTietModel();
        $this->thanhToanModel       = new ThanhToanModel();
        $this->giaoHangModel        = new GiaoHangModel();

        // Tương tác
        $this->binhLuanModel    = new BinhLuanModel();
        $this->danhGiaHangModel = new DanhGiaHangModel();
        $this->lienHeModel      = new LienHeModel();

        // Giảm giá
        $this->giamGiaModel         = new GiamGiaModel();
        $this->giamGiaNguoiDungModel= new GiamGiaNguoiDungModel();

        // Địa chỉ
        $this->diaChiModel              = new DiaChiModel();
        $this->chiTietQuanHuyenModel    = new ChiTietQuanHuyenModel();
        $this->chiTietXaModel            = new ChiTietXaModel();
        $this->chiTietSoNhaDuongModel    = new ChiTietSoNhaDuongModel();
    }

}
