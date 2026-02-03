<?php
class Size {
    public $id;
    public $ten;

}

class SizeModel extends BaseModel {
    public function lay_size(){
        try{
            $sql = "SELECT * FROM size";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }
}
?>
