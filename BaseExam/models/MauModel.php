<?php
class Mau {
    public $id;
    public $ten;
    public $trang_thai;
    public $anh;
    public $id_san_pham;
}

class MauModel extends BaseModel {
    //lấy toàn bộ
    public function lay_het_mau(){
        try{
            $sql = "SELECT * FROM mau";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([]);
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        }
    }

    public function them_mau($id_san_pham, $ten, $trang_thai,$anh){
        try{
            $sql = "INSERT INTO mau(ten, trang_thai, id_san_pham, anh)
                    VALUES(:ten, :trang_thai, :id_san_pham, :anh)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_san_pham'      => $id_san_pham,
                ':ten'              => $ten,
                ':trang_thai'       => $trang_thai,
                ':anh'              => $anh
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        }
    }

    public function xoa_mau($id_sp){
       try{
            $sql = "DELETE FROM mau WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_sp'      => $id_sp
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }


    //lấy tất cả màu thuộc sản phẩm
    public function lay_mau($id_sp){
       try{
            $sql = "SELECT * FROM mau WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_sp'      => $id_sp
            ]);
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // tìm màu theo id
    public function tim_mau_id($id){
       try{
            $sql = "SELECT * FROM mau WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id'      => $id
            ]);
            return $stmt->fetch(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // lấy tất cả id của mau 
    public function lay_tat_id_sp(){
       try{
            $sql = "SELECT id_san_pham FROM mau ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    //cập nhật 
    public function cap_nhap_mau($id, $anh, $ten){
       try{
            $sql = "UPDATE mau 
                    SET anh = :anh,
                        ten = :ten
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'    =>$id,
                ':anh'   =>$anh,
                ':ten'   =>$ten,
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // xóa màu theo id
    public function xoa_mau_id($id){
        try{
            $sql = "DELETE FROM mau WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id'=>$id]);

        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). $sql;
        }
    }
}
?>
