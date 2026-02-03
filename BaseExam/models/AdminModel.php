<?php
class Admin{
    public $id;
    public $ten;
    public $email;
    public $quyen;
    public $trang_thai;
    public $anh;
    public $ngay_sinh;
    public $mat_khau;
    public $sdt;
}

class AdminModel extends BaseModel{
    public function lay_het_nhan_vien(){
        try{
            $sql = "SELECT * FROM admin WHERE quyen = 2";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). die($sql); //hiển thị toàn bộ câu lệnh truy vấn nếu sảy ra
        }
    }

    public function lay_het(){
        try{
            $sql = "SELECT * FROM admin";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). die($sql); //hiển thị toàn bộ câu lệnh truy vấn nếu sảy ra
        }
    }

    public function lay_email(){
        try{
            $sql = "SELECT email FROM admin";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $data = $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage();
        }
    }

    public function xoa($id){
        try{
            $sql = "DELETE FROM admin WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id'=>$id]);
            return $stmt->rowCount();
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). die($sql); //hiển thị toàn bộ câu lệnh truy vấn nếu sảy ra
        }
    }

    public function them($Admin){
        try{
            $sql ="INSERT INTO admin(ten, email, mat_khau, quyen, trang_thai, anh, ngay_sinh, sdt)
                VALUES (:ten, :email, :mat_khau, :quyen, :trang_thai, :anh, :ngay_sinh, :sdt)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':ten'       => $Admin->ten,
                ':email'     => $Admin->email,
                ':mat_khau'  => $Admin->mat_khau,
                ':quyen'     => $Admin->quyen,
                ':trang_thai'=> $Admin->trang_thai,
                ':anh'       => $Admin->anh,
                ':ngay_sinh' => $Admin->ngay_sinh,
                ':sdt'       => $Admin->sdt
            ]);
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). die($sql);
        }
    }

public function timAdmin($id){
    try {
        $sql = "SELECT * FROM admin WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        $admin = new Admin();
        $admin->id         = $data['id'];   
        $admin->ten        = $data['ten'];
        $admin->email      = $data['email'];
        $admin->mat_khau   = $data['mat_khau'];
        $admin->quyen      = $data['quyen'];
        $admin->sdt        = $data['sdt'];
        $admin->ngay_sinh  = $data['ngay_sinh'];
        $admin->trang_thai = $data['trang_thai'];
        $admin->anh        = $data['anh'];

        return $admin;

    } catch (PDOException $e) {
        die("Lỗi truy vấn: " . $e->getMessage());
    }

    }
    
    public function khoa_nhan_vien($admin){
        try{
            $sql = "UPDATE admin
                    SET trang_thai = :trang_thai
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $admin->id,
                ':trang_thai' => $admin->trang_thai
            ]);
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage();
        }
    }

    public function mo_khoa_nv($admin){
        try{
            $sql = "UPDATE admin 
                    SET trang_thai = :trang_thai
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':trang_thai'     =>$admin->trang_thai,
                ':id'             =>$admin->id
            ]);
        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage(). $sql;
        }
    }

    public function sua_nv($admin){
        try{
            $sql = "UPDATE admin 
                   SET ten = :ten, email = :email, anh = :anh, ngay_sinh = :ngay_sinh, sdt = :sdt
                   WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':ten'        =>$admin->ten,
                ':email'      =>$admin->email,
                ':anh'        =>$admin->anh,
                ':ngay_sinh'  =>$admin->ngay_sinh,
                ':sdt'        =>$admin->sdt,
                ':id'         =>$admin->id
            ]);

        }catch(Exception $err){
            echo "Lỗi: ".$err->getMessage();
        }
    }

} 
?>