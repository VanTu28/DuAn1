<?php
$act = $_GET['act'] ?? '/';


    
     match ($act) {
     
     '/'=>(new HomeController())->Home(),
     'danh-sach-nguoi-dung' => (new UserController()) -> ViewUser(),
     'danh-sach-tour' => (new TourController()) -> ViewTour(),
 };
     
 

//  Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

 
?>