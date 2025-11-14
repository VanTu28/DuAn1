<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class UserModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllUser()
    {
        $sql = 'select * from users';
        $stmt = $this -> conn -> prepare($sql);
        $stmt -> execute();
        $users = $stmt -> fetchAll();
        return $users;
    }
}
