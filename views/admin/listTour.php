<?php
    require_once 'header.php';
?>
    <aside>
        <?php
    require_once 'sidebar.php';
        ?>
    </aside>

    <main>
    <center><h1>Danh sách tour</h1></center><br><hr><br>

    <div class="add-user-container">
        <a href="#" class="add-user-btn">Thêm tour mới</a>
    </div>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tên tour</th>
            <th>Loại tour</th>
            <th>Giá</th>
            <th>Thời lượng tour</th>
            <th>Ảnh tour</th>
            <th>Trạng thái</th>
            <th colspan="2">Hành động</th>
        </tr>
        <?php foreach($tours as $chuyen): ?>
        <tr>
            <td><?= $chuyen['id'] ?></td>
            <td><?= $chuyen['name'] ?></td>
            <td><?= $chuyen['type'] ?></td>
            <td><?= number_format($chuyen['price'])?> VNĐ</td>
            <td><?= $chuyen['duration_days'] ?></td>
            <td>
                <img src="<?=BASE_URL .  $chuyen['image'] ?>" width="100">
            </td>
            <td><?= $chuyen['status'] ?></td>
            <td>
                <a href="#" class="view-tour">👁</a>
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