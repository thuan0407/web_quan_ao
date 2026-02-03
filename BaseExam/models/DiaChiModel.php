<?php
class DiaChi {
    public $id;
    public $id_nguoi_dung;
    public $tinh;
    public $xa;
    public $duong_so_nha;
}

class DiaChiModel extends BaseModel {

    public function them($id_nguoi_dung, $tinh, $xa, $duong_so_nha){
        try{
            $sql = "INSERT INTO dia_chi(id_nguoi_dung, tinh, xa, duong_so_nha)
                    VALUES(:id_nguoi_dung, :tinh, :xa, :duong_so_nha)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                'id_nguoi_dung' =>$id_nguoi_dung,
                'tinh'          =>$tinh,
                'xa'            =>$xa,
                'duong_so_nha'  =>$duong_so_nha,
            ]);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }

    public function lay_dia_chi_idnd($id_nguoi_dung){
        try{
            $sql = "SELECT * FROM dia_chi WHERE id_nguoi_dung = :id_nguoi_dung";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                'id_nguoi_dung' =>$id_nguoi_dung
            ]);
            return $stmt->fetch(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn :".$err->getMessage(). $sql;
        }
    }
}
?>
