<?php
// có class chứa các function thực thi xử lý logic 
class UserController
{
    public $modelUser;

    public function __construct()
    {
        $this->modelUser = new UserModel();
    }

    

    public function ViewUser() {
        $users = $this -> modelUser -> getAllUser();
        require_once './views/admin/listUser.php';
    }
}
