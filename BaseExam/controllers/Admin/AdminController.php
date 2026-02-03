<?php

class AdminController extends BaseController{

    // quản lý nhân viên
    public function HomeAdmin(){
        include './views/Admin/Home.php';
    }

    public function quan_ly_nhan_vien(){
        $loi = "";
        $danh_sach_NV = $this->adminModel->lay_het_nhan_vien();

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tu_khoa = $_POST['tu_khoa'];
            $danh_sach_KQ = [];

            if($tu_khoa ==""){
                $loi = "Bạn chưa nhập dữ liệu";
            }else{
                foreach($danh_sach_NV as $ds_NV){
                    if(stripos($ds_NV->ten,$tu_khoa) !==false || stripos($ds_NV->email,$tu_khoa) !== false){
                        $danh_sach_KQ[] = $ds_NV;
                    }
                }

                if(empty($danh_sach_KQ)){
                    $loi = "Không tìm thấy";
                }else{
                    $danh_sach_NV = $danh_sach_KQ;
                }
            }
            
        }
        include './views/Admin/Quan_ly_nhan_vien/Noi_dung.php';
    }

    public function delete_admin($id){
        if($id){
            $ket_qua = $this->adminModel->xoa($id);
            if($ket_qua ==1){
                header("Location:?action=quan_ly_nhan_vien&msg=1");
                exit();
            }else{
                echo "<script>alert('Xóa thất bại')</script>";
            }
        }
        include './views/Admin/Quan_ly_nhan_vien/Noi_dung.php';
    }

    public function them_nhan_vien(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $admin = new Admin();
          $admin->ten           =$_POST['ten'];
          $admin->email         =$_POST['email'];
          $admin->mat_khau      =$_POST['mat_khau'];
          $admin->sdt           =$_POST['sdt'];
          $admin->ngay_sinh     =$_POST['ngay_sinh'];
          $admin->quyen         =2;
          $admin->trang_thai    =1;

            $danh_sach_email = $this->adminModel->lay_email();
        
            foreach($danh_sach_email as $ds_email){
                if($ds_email->email === $admin->email){
                    header("Location:?action=them_nhan_vien&loi=1");
                    exit();
                }else{
                    if (isset($_FILES['anh']) && $_FILES['anh']['error'] === 0) {
                        $admin->anh = upload_file('ImgAvatar', $_FILES['anh']);
                    }

                     $ket_qua = $this->adminModel->them($admin);
                    if($ket_qua){
                            header("Location:?action=them_nhan_vien&msg=1");
                            exit();
                    }else{
                            echo "<script>alert('Thêm nhân viên thất bại')</script>";
                            exit();
                    }
                }
            }
        }
        include './views/Admin/Quan_ly_nhan_vien/Them_NV.php';
    }

    public function chi_tiet_nhan_vien($id){
        $nhan_vien = $this->adminModel->timAdmin($id);
        if($_SERVER['REQUEST_METHOD'] ==='POST'){
            $nhan_vien->ten           = $_POST['ten'];
            $nhan_vien->email         = $_POST['email'];
            $nhan_vien->sdt           = $_POST['sdt'];
            $nhan_vien->ngay_sinh     = $_POST['ngay_sinh'];
            $anh_cu                   = $nhan_vien->anh;

            if (isset($_FILES['anh']) && $_FILES['anh']['error'] === 0) {
                $nhan_vien->anh = upload_file('ImgAvatar', $_FILES['anh']);
            }else{
                $nhan_vien->anh = $anh_cu;
            }

            $ket_qua = $this->adminModel->sua_nv($nhan_vien);
            if($ket_qua){
                    header("Location:?action=chi_tiet_nhan_vien&sua_nv=1&id=$nhan_vien->id");
                    exit();
            }else{
                    echo "<script>alert('Sửa nhân viên thất bại')</script>";
                    exit();
            }
        }
        include './views/Admin/Quan_ly_nhan_vien/chi_tiet_NV.php';
    }

    public function khoa_nhan_vien($id){
        $nhan_vien = $this->adminModel->timAdmin($id);
        $nhan_vien->trang_thai = 2;
        $ket_qua = $this->adminModel->khoa_nhan_vien($nhan_vien);
        if($ket_qua){
            header("Location:?action=quan_ly_nhan_vien&khoa_nv=1");
            exit();
        }else{
            echo "<script>alert('Khóa nhân viên thất bại')</script>";
        }
    }

    public function mo_khoa_nv($id){
       $nhan_vien = $this->adminModel->timAdmin($id);
        $nhan_vien->trang_thai = 1;
        $ket_qua = $this->adminModel->mo_khoa_nv($nhan_vien);
        if($ket_qua){
            header("Location:?action=quan_ly_nhan_vien&mo_khoa_nv=1");
            exit();
        }else{
            echo "<script>alert('Mở Khóa nhân viên thất bại')</script>";
        } 
    }


    // quản danh mục sản phẩm
    public function quan_ly_danh_muc(){
        $ds_id_sp = $this->sanPhamModel->lay_het_id_sp();
        $danh_sach_danh_muc = $this->danhMucModel->lay_danh_muc();

        if($_SERVER['REQUEST_METHOD']==='POST'){
            $danh_muc = new DanhMuc();
            $danh_muc->ten  = $_POST['ten_danh_muc'];
            $danh_muc->ngay = date('y-m-d');
            $danh_muc->trang_thai = 1;
            
            if($this->danhMucModel->them_danh_muc($danh_muc)){
                $_SESSION['them_thanh_cong'] = "Thêm thành công danh muc";
                header("Location:?action=quan_ly_danh_muc");
                exit();
            }else{
                echo "<script>alert('Thêm danh mục thất bại')</script>";
                exit();
            }
        }
        include './views/Admin/Quan_ly_danh_muc/noi_dung.php';
    }

    public function sua_danh_muc($id){
        //tìm kiếm danh mục
        $id_dm = $id;
        $danh_muc = $this->danhMucModel->tim_danh_muc_id($id);
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $ten = $_POST['danh_muc'];
            if($this->danhMucModel->sua_danh_muc($ten,$id)){
                $_SESSION['thong_bao']="Sửa thành công";
                header("Location:?action=sua_danh_muc&id=$id_dm");
                exit();
            }
        }
        include './views/Admin/Quan_ly_danh_muc/sua.php';
    }

    public function xoa_danh_muc($id){
        if($id){
            if($this->danhMucModel->xoa_danh_muc($id)){
                $_SESSION['xoa_thanh_cong'] = "Xóa thành công danh mục";
                header("Location:?action=quan_ly_danh_muc");
                exit();
            }else{
                $_SESSION['xoa_that_bai'] = "Xóa thất bại, danh mục đã có sản phẩm không thể xóa";
                header("Location:?action=quan_ly_danh_muc");
                exit();
            }
        }
    }

    public function khoa_danh_muc($id){
        if($id){
            $trang_thai = 2;
            if($this->danhMucModel->khoa_danh_muc($id, $trang_thai)){
                $_SESSION['khoa_danh_muc'] = "Khóa danh mục thành công";
                header("Location:?action=quan_ly_danh_muc");
                exit();
            }else{
                echo "<script>alert('Khóa danh mục thất bại')</script>";
                exit();
            }
        }
    }

    public function mo_khoa_danh_muc($id){
       if($id){
            $trang_thai = 1;
            if($this->danhMucModel->mo_khoa_danh_muc($id, $trang_thai)){
                $_SESSION['mo_khoa_danh_muc'] = "Mở khóa danh mục thành công";
                header("Location:?action=quan_ly_danh_muc");
                exit();
            }else{
                echo "<script>alert('Mở khóa danh mục thất bại')</script>";
                exit();
            }
        } 
    }
}

?>