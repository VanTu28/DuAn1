<?php
// có class chứa các function thực thi xử lý logic 
class HomeController
{
    public $modelHome;

    public function __construct()
    {
        $this->modelHome = new HomeModel();
    }

    public function Home()
    {
        
        require_once './views/admin/main.php';
    }

    
}
