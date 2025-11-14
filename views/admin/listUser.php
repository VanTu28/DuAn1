<?php
    require_once 'header.php';
?>
    <aside>
        <?php
    require_once 'sidebar.php';
        ?>
    </aside>

    <main>
    <center><h1>Danh sách người dùng</h1></center><br><hr><br>

    <div class="add-user-container">
        <a href="#" class="add-user-btn">Thêm người dùng</a>
    </div>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tài khoản</th>
            <th>Mật khẩu</th>
            <th>Quyền</th>
            <th>SĐT</th>
            <th>Ngày tạo</th>
            <th colspan="2">Hành động</th>
        </tr>
        <?php foreach($users as $nguoidung): ?>
        <tr>
            <td><?= $nguoidung['id'] ?></td>
            <td><?= $nguoidung['name'] ?></td>
            <td><?= $nguoidung['password'] ?></td>
            <td><?= $nguoidung['role'] ?></td>
            <td><?= $nguoidung['phone'] ?></td>
            <td><?= $nguoidung['created_at'] ?></td>
            <td>
                <a href="#" class="table-action-btn edit">Sửa</a>
                <a href="#" class="table-action-btn delete" onclick="return confirm('Xác nhận xóa?')">Xóa</a>
            </td>
            
        </tr>
        <?php endforeach; ?>
    </table>
    </main>

    
<?php
    require_once 'footer.php';
?>