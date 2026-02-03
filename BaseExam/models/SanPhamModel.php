<?php
class SanPham {
    public $id;
    public $ten;
    public $mo_ta;
    public $so_luong_da_ban;
    public $trang_thai;
    public $giam_gia;
    public $anh;
    public $id_admin;
    public $id_danh_muc;
}

class SanPhamModel extends BaseModel {
    public function lay_san_pham(){
        try{
            $sql = "SELECT sp.*, dm.ten as ten_danh_muc 
                    FROM san_pham as sp
                    JOIN danh_muc as dm
                    ON dm.id = sp.id_danh_muc";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function doi_trang_thai($id, $trang_thai){
        try{
            $sql = "UPDATE san_pham
                    SET trang_thai = :trang_thai
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'            =>$id,
                ':trang_thai'    =>$trang_thai
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function tim_san_pham_id($id){
        try{
            $sql = "SELECT sp.*, dm.ten as ten_danh_muc 
                    FROM san_pham as sp
                    JOIN danh_muc as dm
                    ON dm.id = sp.id_danh_muc
                    WHERE sp.id = :id";
                    
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id'=>$id]);
            return $stmt->fetch(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function them_sp(SanPham $sp_moi){
        try{
            $sql = "INSERT INTO san_pham(ten, mo_ta, trang_thai, giam_gia, id_admin, id_danh_muc, anh)
                    VALUES(:ten, :mo_ta, :trang_thai, :giam_gia, :id_admin, :id_danh_muc, :anh)";    
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':ten'        =>$sp_moi->ten,
                ':mo_ta'      =>$sp_moi->mo_ta,
                ':trang_thai' =>$sp_moi->trang_thai,
                ':giam_gia'   =>$sp_moi->giam_gia,
                ':id_admin'   =>$sp_moi->id_admin,
                ':id_danh_muc'=>$sp_moi->id_danh_muc,
                ':anh'        =>$sp_moi->anh
                ]);
             return $this->pdo->lastInsertId(); // ✅ ĐÚNG

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function xoa_sp($id){
       try{
            $sql = "DELETE FROM san_pham WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'      => $id
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // lấy toàn bộ id của sp thành mảng một chiều
    public function lay_het_id_sp(){
        try{
            $sql = "SELECT id FROM san_pham";
            $stmt =$this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    //hàm cập nhật
    public function cap_nhap($san_pham){
        try{
            $sql = "UPDATE san_pham 
                   SET ten=:ten, id_danh_muc=:id_danh_muc, anh=:anh, mo_ta=:mo_ta, giam_gia = :giam_gia
                   WHERE id = :id";
            $stmt =$this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'            =>$san_pham->id,
                ':ten'           =>$san_pham->ten,
                ':id_danh_muc'   =>$san_pham->id_danh_muc,
                ':anh'           =>$san_pham->anh,
                ':mo_ta'         =>$san_pham->mo_ta,
                ':giam_gia'      =>$san_pham->giam_gia,
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }


}
?>
