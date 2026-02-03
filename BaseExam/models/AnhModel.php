<?php
class Anh {
    public $id;
    public $id_san_pham;
    public $anh;
}

class AnhModel extends BaseModel {
    public function them_anh($id_sp, $anh){
        try{
            $sql  = "INSERT INTO anh(anh, id_san_pham)
                    VALUES(:anh, :id_san_pham)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_san_pham'     => $id_sp,
                ':anh'             => $anh,
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    //xóa tất cả ảnh theo id sản phẩm
    public function xoa_anh($id_sp){
       try{
            $sql = "DELETE FROM anh WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_sp'      => $id_sp
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    //xóa ảnh theo tên ảnh và id sản phẩm
    public function xoa_anh_idsp($id_sp, $anh){
        try{
            $sql = "DELETE FROM anh 
                    WHERE anh = :anh
                    AND id_san_pham = :id_sp";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_sp' => $id_sp,
                ':anh'   => $anh,
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        } 
    }

    // lấy ảnh theo id của sản phẩm
        public function tim_anh($id_sp){
       try{
            $sql = "SELECT anh FROM anh WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_sp'      => $id_sp
            ]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // lấy toàn bộ ảnh thuộc id sản phẩm 
    public function lay_ambum_anh($id){
        try{
            $sql = "SELECT anh FROM anh WHERE id_san_pham = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id'=>$id]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage().$sql;
        }
    }


}
?>
