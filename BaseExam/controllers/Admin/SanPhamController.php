<?php
class SanPhamController extends BaseController{
    public function quan_ly_san_pham(){
        $loi = "";
        $danh_sach_sp = $this->sanPhamModel->lay_san_pham();

        // lấy tất cả id của sản phẩm có trong bảng màu
        $ds_id_sp_mau = $this->mauModel->lay_tat_id_sp();

        // lấy tất cả id của màu có trong bảng size chi tiết
        $ds_id_mau_stt = $this->sizeChiTietModel->lay_tat_id_mau();
        if($_SERVER['REQUEST_METHOD']==='POST'){
            $tu_khoa = $_POST['tu_khoa'];
            $mang = [];
            foreach($danh_sach_sp as $sp){
                if(stripos($sp->ten,$tu_khoa)!==false || stripos($sp->ten_danh_muc,$tu_khoa)!==false){
                    $mang []=$sp;
                }

                if(empty($mang)){
                    $loi = "Không có dữ liệu nào!";
                }else{
                    $danh_sach_sp = $mang;
                }
            }
        }

        include './views/Admin/Quan_ly_san_pham/noi_dung.php';
    }

    public function them_san_pham(){
        // biến kiểm tra
        $danh_muc_sp = $this->danhMucModel->lay_danh_muc(); 
        if($_SERVER['REQUEST_METHOD'] === 'POST') {

        // xử lý lưu sản phẩm
            $sp_moi = new SanPham();
            $sp_moi->ten          = $_POST['ten'];
            $sp_moi->giam_gia     = $_POST['giam_gia'];
            $sp_moi->mo_ta        = $_POST['mo_ta'];
            $sp_moi->trang_thai   = 2;
            $sp_moi->id_danh_muc  = $_POST['id_danh_muc'];
            $sp_moi->id_admin     = $_SESSION['admin']['id'];
            if(isset($_FILES['anh']) && $_FILES['anh']['error'] ===0){
                $sp_moi->anh  = upload_file('ImgSanPham', $_FILES['anh']);
            }
            if($id_sp_moi = $this->sanPhamModel->them_sp($sp_moi)){
                // xử lý lưu ảnh
                $danh_sach_anh_phu = $_FILES['anh_phu']['name'];
                foreach($danh_sach_anh_phu as $key=>$ds_anh){
                    if($_FILES['anh_phu']['error'][$key] ===0){
                        $tmp_name = $_FILES['anh_phu']['tmp_name'][$key];
                        $ten_moi   = time().'_'.$ds_anh;
                        $duong_dan = "assets/uploads/ImgSanPham/".$ten_moi;
                        move_uploaded_file($tmp_name, $duong_dan);
                        //lưu vào database
                        $this->anhModel->them_anh($id_sp_moi, $ten_moi);
                    }
                }

                // xử lý lưu video
                $danh_sach_video = $_FILES['video']['name'];
                foreach($danh_sach_video as $key=>$ds_vd){
                    if($_FILES['video']['error'][$key]===0){
                        $tmp_name = $_FILES['video']['tmp_name'][$key]; // file lưu tạm
                        $ten_moi  = time().'_'.$ds_vd;
                        $duong_dan= "assets/uploads/VideoSanPham/".$ten_moi;
                        move_uploaded_file($tmp_name, $duong_dan);
                        // lưu vào database
                        $this->videoModel->them_video($id_sp_moi, $ten_moi);
                    }
                }
        
                // xử lý lưu anh màu
                $danh_sach_mau = $_POST['mau'];
                $anh_mau       = $_FILES['anh_mau'];
                $trang_thai    = 1;

                foreach ($danh_sach_mau as $key => $ten_mau) {

                    $ten_anh_moi = null;

                    if ($anh_mau['error'][$key] === 0) {
                        $file = [
                            'name'     => $anh_mau['name'][$key],
                            'type'     => $anh_mau['type'][$key],
                            'tmp_name' => $anh_mau['tmp_name'][$key],
                            'error'    => $anh_mau['error'][$key],
                            'size'     => $anh_mau['size'][$key],
                        ];

                        $ten_anh_moi = upload_file('ImgSanPham', $file);
                    }

                    // ✅ LƯU 1 MÀU + 1 ẢNH
                    $this->mauModel->them_mau(
                        $id_sp_moi,
                        $ten_mau,
                        $trang_thai,
                        $ten_anh_moi
                    );
                }

                $_SESSION['them_than_cong'] = "Thêm thành công sản phẩm";
                    header("Location:?action=them_san_pham");
                    exit();
            }else{
                echo "thất bại";
            }

            
        }
        include './views/Admin/Quan_ly_san_pham/them_san_pham.php';
    }

    public function khoa_sp($id){
        if($id){
            $trang_thai = 2;
            if($this->sanPhamModel->doi_trang_thai($id, $trang_thai)){
                $_SESSION['khoa_thanh_cong'] = "Khóa thành công sản phẩm";
                header("Location:?action=quan_ly_san_pham");
                exit();
            }else{
                echo "Khóa sản phẩm thất bại";
                exit();
            }
        }
    }

    public function mo_khoa_sp($id){
        if($id){
            $trang_thai = 1;
            if($this->sanPhamModel->doi_trang_thai($id, $trang_thai)){
                $_SESSION['mo_khoa_thanh_cong'] = "Mở khóa thành công sản phẩm";
                header("Location:?action=quan_ly_san_pham");
                exit();
            }else{
                echo "Mở khóa sản phẩm thất bại";
                exit();
            }
        }
    }

    public function chi_tiet_sp($id){
        $san_pham      = $this->sanPhamModel->tim_san_pham_id($id);
        $anh_cu        = $san_pham->anh;
        $danh_muc_sp   = $this->danhMucModel->lay_danh_muc();
        $ds_abum_anh   = $this->anhModel->lay_ambum_anh($id);
        $ds_abum_video = $this->videoModel->lay_ambum_video($id);

        if($_SERVER['REQUEST_METHOD']==='POST'){
            $san_pham->ten         = $_POST['ten'];
            $san_pham->id_danh_muc = $_POST['id_danh_muc'];
            $san_pham->mo_ta       = $_POST['mo_ta'];
            $san_pham->giam_gia    = $_POST['giam_gia'];

            //kiểm tra xem anh hoặc video 
            if(isset($_POST['anh_hien_tai']) && isset($_POST['video_hien_tai'])){
                //kiểm tra ảnh 
                if(isset($_FILES['anh_san_pham']) && $_FILES['anh_san_pham']['error']===0){
                    $san_pham->anh         = upload_file('ImgSanPham',$_FILES['anh_san_pham']);

                    $duong_dan ="assets/uploads/". $anh_cu ;  //dường dẫn
                    if($anh_cu && file_exists($duong_dan.$anh_cu)){
                        unlink($duong_dan);   //xóa ảnh khởi server
                    }
                }else{
                    $san_pham->anh         = $anh_cu;
                }

                //xử lý ảnh cần xóa
                if(isset($_POST['anh_hien_tai'])){
                    $ds_anh_hien_tai = $_POST['anh_hien_tai'];
                    $ds_anh_can_xoa = array_diff($ds_abum_anh,$ds_anh_hien_tai);
                    echo "ảnh cần xóa là :";
                    var_dump($ds_anh_can_xoa);
                    foreach($ds_anh_can_xoa as $key=>$anh){
                        $duong_dan = PATH_ASSETS_UPLOADS . 'ImgSanPham/' . $anh;
                        unlink($duong_dan);
                        
                        $this->anhModel->xoa_anh_idsp($id,$anh);
                    }
                }
                
                // Kiểm tra ảnh mới (anh_moi[]) 
                if (isset($_FILES['anh_moi'])) {
                    $da_anh_moi = $_FILES['anh_moi']['name'];
                    //lưu ảnh mới
                    foreach($da_anh_moi as $key=>$a){
                        $tmp_name = $_FILES['anh_moi']['tmp_name'][$key];
                        $ten_moi  = time(). '_' .$a;
                        $duong_dan = "assets/uploads/ImgSanPham/".$ten_moi;
                        move_uploaded_file($tmp_name,$duong_dan);

                        $this->anhModel->them_anh($id, $ten_moi);
                    }   
                }

                // Kiểm tra video mới (anh_moi[])
                if (isset($_FILES['video_moi'])) {
                    $da_video_moi = $_FILES['video_moi']['name'];
                    foreach($da_video_moi as $key=>$v){
                        $tmp_name = $_FILES['video_moi']['tmp_name'][$key];
                        $ten_moi  = time(). '_' .$v;
                        $duong_dan = "assets/uploads/VideoSanPham/".$ten_moi;
                        move_uploaded_file($tmp_name, $duong_dan);

                        $this->videoModel->them_video($id, $ten_moi);
                    }
                
                }

                //xử lý video cần xóa
                if(isset($_POST['video_hien_tai'])){
                    $video_hien_tai = $_POST['video_hien_tai'];
                    $video_can_xoa = array_diff($ds_abum_video, $video_hien_tai);
                    foreach($video_can_xoa as $key=>$video){
                    // Đảm bảo đường dẫn hệ thống để xóa file
                        $duong_dan = PATH_ASSETS_UPLOADS . 'VideoSanPham/' . $video;

                        if (file_exists($duong_dan)) {
                            unlink($duong_dan);  // Xóa file video
                        } else {
                            echo "File không tồn tại: " . $duong_dan;
                        }

                        // Xóa video trong cơ sở dữ liệu
                        $this->videoModel->xoa_video_idsp($id, $video);
                    }
                }

                // cập nhật dữ liệu vào bảng sản phẩm theo id
                if($this->sanPhamModel->cap_nhap($san_pham)){
                    $_SESSION['thanh_cong']="Cập nhật thành công";
                    header("Location:?action=chi_tiet_sp&id=$id");
                    exit();
                }       

            }else{
                $_SESSION['that_bai']="Cập nhật thất bại phải có ít nhất 1 ảnh và 1 video ";
                    header("Location:?action=chi_tiet_sp&id=$id");
                    exit();
            }
        }
            
        
        include './views/Admin/Quan_ly_san_pham/chi_tiet_sp.php';
    }

    public function xoa_san_pham($id){
        //xóa màu
        if($ket_qua_mau   = $this->mauModel->xoa_mau($id)){
            //xóa ảnh
            $anh_dai_dien =  $this->sanPhamModel->tim_san_pham_id($id);
            $duong_dan_add = "assets/uploads/".$anh_dai_dien->anh;
            var_dump($duong_dan_add);
            unlink($duong_dan_add);

            $anh = $this->anhModel->tim_anh($id);
            foreach($anh as $key=>$a){
                $duong_dan = "assets/uploads/ImgSanPham/".$a;
                if(file_exists($duong_dan)){
                    unlink($duong_dan);
                }
            }
            $ket_qua_anh   = $this->anhModel->xoa_anh($id);

            //xóa video
            $video = $this->videoModel->tim_video($id);
            foreach($video as $key=>$vd){
                $duong_dan = "assets/uploads/VideoSanPham/".$vd;
                if(file_exists($duong_dan)){
                    unlink($duong_dan);
                }
            }
            $ket_qua_video = $this->videoModel->xoa_video($id);

            //xóa sản phẩm
            $ket_qua_sp    = $this->sanPhamModel->xoa_sp($id);
            if($ket_qua_mau!==false && $ket_qua_anh !== false && $ket_qua_video !== false && $ket_qua_sp !== false){
                $_SESSION['thong_bao_xoa']= 'Xóa thành công sản phẩm';
                header("Location:?action=quan_ly_san_pham");
                exit();
            }
        }else{
            $_SESSION['thong_bao_loi']= 'Xóa thất bại, màu đã được cài size';
                header("Location:?action=quan_ly_san_pham");
                exit();
        }

        
    }

    //mau
    public function mau($id){
        $mau = $this->mauModel->lay_mau($id);    
        $id_sp = $id; 
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(isset($_FILES['anh']) && $_FILES['anh']['error']===0){
                $anh = upload_file("ImgSanPham", $_FILES['anh']);
            }else{
                echo "lỗi không có ảnh";
            }

            $ten_mau = $_POST['ten_mau'];
            $trang_thai = 1;
            if($this->mauModel->them_mau($id, $ten_mau, $trang_thai,$anh)){
                $_SESSION['thanh_cong']="Thêm thành công";
                header("Location:?action=mau&id=$id");
                exit();
            }
        }
        include './views/Admin/Quan_ly_san_pham/mau.php';
    }

    //xóa màu 
    public function xoa_mau($id_mau, $id_sp){
        if($id_mau){
            $mau = $this->mauModel->tim_mau_id($id_mau);
            $anh_mau = $mau->anh;
            $duong_dan ="assets/uploads/". $anh_mau ;  //dường dẫn
            if($anh_mau && file_exists($duong_dan.$anh_mau)){
                unlink($duong_dan);   //xóa ảnh khởi server
            }

            //xóa ảnh khỏi cơ sở dữ liệu
            if($this->mauModel->xoa_mau_id($id_mau)){
                $_SESSION['xoa_mau_thanh_cong']= "Xóa màu thành công";
                header("Location:?action=mau&id=$id_sp");
                exit();
            }else{
                $_SESSION['xoa_mau_loi']= "Xóa thất bại vì màu đã có thuộc tính sai!";
                header("Location:?action=kich_co&id=$id_mau&id_sp=$id_sp");
                exit();
            }
        }
    }

    // size 
    public function kich_co($id, $id_sp){
        $danh_sach_size =  $this->sizeModel->lay_size();
        $danh_sach_mau  =  $this->mauModel->lay_het_mau();
        $id_mau = $id;
        $id_sp  = $id_sp;
        $mau_da_chon = $this->mauModel->tim_mau_id($id_mau);

        // lấy tất cả size thuộc màu
        $danh_sach_size_thoc_mau = $this->sizeChiTietModel->lay_sct_id($id_mau);
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if(!isset($_POST['gia'])){
                echo "không tồn tại giá trị gì ";  
                $ten_mau = $_POST['ten_mau'];
                $anh_cu = $mau_da_chon->anh;
                if(isset($_FILES['anh_mau']) && $_FILES['anh_mau']['error']===0){
                    $anh_mau = upload_file("ImgSanPham", $_FILES['anh_mau']);
                    //xóa ảnh khỏi server
                    $duong_dan = "assets/uploads/".$anh_cu;
                    unlink($duong_dan);
                }else{
                    $anh_mau = $anh_cu;
                }

                if($this->mauModel->cap_nhap_mau($id_mau, $anh_mau, $ten_mau)){
                    $_SESSION['thong_bao'] ="Thành công";
                    header("Location:?action=kich_co&id=$id&id_sp=$id_sp");
                    exit();
                }
            }else{
                // Lấy dữ liệu từ form POST
                $id_size  = $_POST['id_size'];      // Mảng chứa các id size
                $gia      = $_POST['gia'];              // Mảng chứa giá
                $so_luong = $_POST['so_luong'];    // Mảng chứa số lượng

                //xử lý màu và ảnh của màu
                $ten_mau = $_POST['ten_mau'];
                $anh_cu = $mau_da_chon->anh;
                if(isset($_FILES['anh_mau']) && $_FILES['anh_mau']['error']===0){
                    $anh_mau = upload_file("ImgSanPham", $_FILES['anh_mau']);
                }else{
                    $anh_mau = $anh_cu;
                }
                $this->mauModel->cap_nhap_mau($id_mau, $anh_mau, $ten_mau);

                // Lưu vào database
                foreach ($id_size as $key => $size_id) {
                    $sizeChiTiet = new SizeChiTiet();
                    $sizeChiTiet->id_size    = $size_id;
                    $sizeChiTiet->gia        = $gia[$key];
                    $sizeChiTiet->so_luong   = $so_luong[$key];
                    $sizeChiTiet->trang_thai = 1;
                    $sizeChiTiet->thoi_gian  = date('Y-m-d H:i:s');
                    $sizeChiTiet->id_mau     = $id;   // ID của màu

                    // Lưu vào cơ sở dữ liệu
                    $this->sizeChiTietModel->them($sizeChiTiet);
                }

                $_SESSION['thong_bao'] ="Thành công";
                header("Location:?action=kich_co&id=$id&id_sp=$id_sp");
                exit();
            }
        }

        // Gọi view hiển thị (nếu cần)
        include './views/Admin/Quan_ly_san_pham/kich_co.php';
    }

    //xóa size chi tiết sản phẩm
    public function xoa_size_tt($id,$id_k,$id_sp){
        if($id){
            $size_tt = $this->sizeChiTietModel->tim_id($id);
            if($this->sizeChiTietModel->xoa_size_tt($id)){
                $_SESSION['tb_thanh_cong'] = "Xóa thành công";
                header("Location:?action=kich_co&id=$id_k&id_sp=$id_sp");
            }else{
                echo "<script>alert('Xóa thất bại')</script>";
            }
        }
    }

    //hàm xóa size chi tiết
    public function khoa_tt_size($id,$id_k,$id_sp){
        if($id){
            $trang_thai = 2;
            if($this->sizeChiTietModel->doi_trang_thai($id, $trang_thai)){
                $_SESSION['thong_bao_khoa']="Khóa thành công ";
                header("Location:?action=kich_co&id=$id_k&id_sp=$id_sp");
                exit();
            }
        }
    }

    public function mo_khoa_tt_size($id,$id_k,$id_sp){
        if($id){
            $trang_thai = 1;
            if($this->sizeChiTietModel->doi_trang_thai($id, $trang_thai)){
                $_SESSION['thong_bao_mo_khoa']="Mở Khóa thành công ";
                header("Location:?action=kich_co&id=$id_k&id_sp=$id_sp");
                exit();
            }
        }
    }

    public function sua_tt_size($id,$id_k,$id_sp){
        $id_mau = $id_k;
        $id_sp  = $id_sp;
        $danh_sach_size =  $this->sizeModel->lay_size();
        $size_tt = $this->sizeChiTietModel->tim_id($id);
        if($_SERVER['REQUEST_METHOD']){
            echo "tuyệt vời quá bạn ơi";
        }
        include './views/Admin/Quan_ly_san_pham/sua.php';
    }
}

?>