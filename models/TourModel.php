<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class TourModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllTours()
    {
        $sql = 'select * from tours';
        $stmt = $this -> conn -> prepare($sql);
        $stmt -> execute();
        $tours = $stmt -> fetchAll();
        return $tours;
    }
}
