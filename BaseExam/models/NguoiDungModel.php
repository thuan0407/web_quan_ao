<?php
class NguoiDung {
    public $id;
    public $ten;
    public $email;
    public $mat_khau;
    public $trang_thai;
    public $anh;
    public $ngay_sinh;
    public $vip;
    public $so_dien_thoai;
}

class NguoiDungModel extends BaseModel {
    // lấy tất cả
    public function lay_tat(){
        try{
            $sql = "SELECT * FROM nguoi_dung";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

    //lấy tất cả email
    public function lay_email(){
        try{
            $sql = "SELECT email FROM nguoi_dung";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

    //thêm người dung
    public function them($ten, $email, $mat_khau, $anh, $ngay_sinh, $trang_thai, $vip, $so_dien_thoai){
        try{
            $sql = "INSERT INTO nguoi_dung(ten, email, mat_khau, anh, ngay_sinh, trang_thai, vip, so_dien_thoai)
                   VALUES(:ten, :email, :mat_khau, :anh, :ngay_sinh, :trang_thai, :vip, :so_dien_thoai)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'ten'                  =>$ten,
                'email'                =>$email,
                'mat_khau'             =>$mat_khau,
                'anh'                  =>$anh,
                'ngay_sinh'            =>$ngay_sinh,
                'trang_thai'           =>$trang_thai,
                'vip'                  =>$vip,
                'so_dien_thoai'        =>$so_dien_thoai,
            ]);
            return $this->pdo->lastInsertId();

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

    //thay đổi trang thái 
    public function trang_thai($id, $trang_thai){
        try{
            $sql = "UPDATE nguoi_dung 
                    SET trang_thai = :trang_thai
                    WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id'               =>$id,   
                ':trang_thai'       =>$trang_thai   
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

    //lấy thông tin người dùng theo id
    public function lay_nguoi_dung($id){
        try{
            $sql = "SELECT * FROM nguoi_dung WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id'=>$id]);
            return $stmt->fetch(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

}
?>
