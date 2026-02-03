<?php
class DanhMuc {
    public $id;
    public $ten;
    public $ngay;
    public $trang_thai;
}

class DanhMucModel extends BaseModel {
    public function lay_danh_muc(){
        try{
            $sql = "SELECT * FROM danh_muc";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage();
        }
    }

    public function them_danh_muc($danh_muc){
        try{
            $sql = "INSERT INTO danh_muc(ten, ngay, trang_thai)
                   VALUE (:ten, :ngay, :trang_thai)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':ten'          =>$danh_muc->ten,
                ':ngay'         =>$danh_muc->ngay,
                ':trang_thai'   =>$danh_muc->trang_thai
            ]);
            return $stmt->rowCount();

        }catch(Exception $err){
            echo "Lỗi tuy vấn: ".$err->getMessage();
        }
    }

    public function xoa_danh_muc($id){
        try{
            $sql = "DELETE FROM danh_muc WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id'=>$id]);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function khoa_danh_muc($id, $trang_thai){
        try{
            $sql = "UPDATE danh_muc 
                    SET trang_thai = :trang_thai
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':trang_thai'  =>$trang_thai,
                ':id'           =>$id
            ]);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function mo_khoa_danh_muc($id, $trang_thai){
        try{
            $sql = "UPDATE danh_muc 
                    SET trang_thai = :trang_thai
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':trang_thai'   => $trang_thai,
                ':id'           => $id
            ]);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function tim_danh_muc_id($id){
        try{
            $sql = "SELECT * FROM danh_muc WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id'           => $id
            ]);
            return $stmt->fetch(PDO::FETCH_OBJ);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function sua_danh_muc($ten, $id){
        try{
            $sql = "UPDATE danh_muc 
                    SET ten = :ten
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':ten'          => $ten,
                ':id'           => $id
            ]);
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

}
?>

