<?php
class Video {
    public $id;
    public $id_san_pham;
    public $video;
}

class VideoModel extends BaseModel {
    public function them_video($id_san_pham, $video){
        try{
            $sql = "INSERT INTO video(video, id_san_pham)
                    VALUES(:video, :id_san_pham)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':video'            => $video,
                ':id_san_pham'      => $id_san_pham
            ]);
            
        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        }
    }

    public function xoa_video($id_sp){
       try{
            $sql = "DELETE FROM video WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_sp'      => $id_sp
            ]);

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    public function tim_video($id_sp){
       try{
            $sql = "SELECT video FROM video WHERE id_san_pham = :id_sp";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id_sp'      => $id_sp
            ]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);// Trả về mảng 1 chiều chứa các tên video 

        }catch(Exception $err){
            echo "lỗi truy vấn: ".$err->getMessage().$sql;
        } 
    }

    // lấy toàn bộ video thuộc id sản phẩm 
    public function lay_ambum_video($id){
        try{
            $sql = "SELECT video FROM video WHERE id_san_pham = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id'=>$id]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        }catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage().$sql;
        }
    }

    public function xoa_video_idsp($id_sp, $video){
    try{
            $sql = "DELETE FROM video WHERE id_san_pham = :id_sp AND video = :video";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id_sp' => $id_sp,
                ':video' => $video
            ]);
        } catch(Exception $err){
            echo "Lỗi truy vấn: ".$err->getMessage();
        } 
    }

}
?>
