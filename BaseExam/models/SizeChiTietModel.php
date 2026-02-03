<?php
class SizeChiTiet {
    public $id;
    public $gia;
    public $so_luong;
    public $trang_thai;
    public $thoi_gian;
    public $id_mau;
    public $id_size;
}

class SizeChiTietModel extends BaseModel {
    public function them(SizeChiTiet $size_chi_tiet){
        try{
            $sql = "INSERT INTO size_chi_tiet(gia, so_luong, trang_thai, thoi_gian, id_mau, id_size)
                    VALUES(:gia, :so_luong, :trang_thai, :thoi_gian, :id_mau, :id_size)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':gia'            =>$size_chi_tiet->gia,
                ':so_luong'       =>$size_chi_tiet->so_luong,
                ':trang_thai'     =>$size_chi_tiet->trang_thai,
                ':thoi_gian'      =>$size_chi_tiet->thoi_gian,
                ':id_mau'         =>$size_chi_tiet->id_mau,
                ':id_size'        =>$size_chi_tiet->id_size,
            ]);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function lay_sct_id($id_mau){
        try{
            $sql = "SELECT * FROM size_chi_tiet WHERE id_mau = :id_mau";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_mau'=>$id_mau,
            ]);
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function xoa_size_tt($id){
        try{
            $sql = "DELETE FROM size_chi_tiet WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'=>$id
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function tim_id($id){
        try{
            $sql = "SELECT * FROM size_chi_tiet WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id'=>$id
            ]);
            return $stmt->fetch(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    // lấy tất cả id của màu có trong size chi tiết
        public function lay_tat_id_mau(){
       try{
            $sql = "SELECT id_mau FROM size_chi_tiet ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    //thay đổi trạng thái
    public function doi_trang_thai($id,$trang_thai){
        try{
            $sql ="UPDATE size_chi_tiet 
                   SET trang_thai = :trang_thai
                   WHERE id = :id";
            $stmt=$this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'               =>$id,
                ':trang_thai'       =>$trang_thai,
            ]);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage().$sql;
        }
    }

}
?>