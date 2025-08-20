<?php

	require_once("../model/connect.php");
	error_reporting(2);

	// Xóa sản phẩm
	if (isset($_GET['ps']))
	{
		echo "<script type=\"text/javascript\">alert(\"Bạn đã xóa sản phẩm thành công!\");</script>";
	}
	if (isset($_GET['pf']))
	{
		echo "<script type=\"text/javascript\">alert(\"Không thể xóa sản phẩm!\");</script>";
	}

	// Thêm sản phẩm
    if (isset($_GET['addps']))
    {
        echo "<script type=\"text/javascript\">alert(\"Bạn đã thêm sản phẩm thành công!\");</script>";  
    }
    if (isset($_GET['addpf']))
    {
        echo "<script type=\"text/javascript\">alert(\"Thêm sản phẩm thất bại!\");</script>";
    }
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
    /* Tạo khung cho bảng */
    #product-table {
        border: 1px solid #ddd;
        border-collapse: collapse;
        width: 100%;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    #product-table th, #product-table td {
        border: 1px solid #ddd;
        padding: 12px 15px;
        text-align: center;
        vertical-align: middle;
    }
    #product-table th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: 600;
    }
    #product-table tbody tr:hover {
        background-color: #f1f1f1;
    }
    /* Ảnh sản phẩm bo góc và cố định kích thước */
    #product-table img {
        border-radius: 5px;
        object-fit: cover;
        width: 100px;
        height: 100px;
    }
    /* Icon chỉnh sửa, xóa đổi màu khi hover */
    .fa-pencil:hover {
        color: #ffc107; /* màu vàng */
        cursor: pointer;
    }
    .fa-trash-o:hover {
        color: #dc3545; /* màu đỏ */
        cursor: pointer;
    }
</style>

<div id="page-wrapper" style="padding: 20px;">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 mb-3">
				<h1 class="page-header text-center">Danh sách sản phẩm</h1>
			</div>

			<table id="product-table">
				<thead>
					<tr>
						<th>STT</th>
						<th>Tên sản phẩm</th>
						<th>Mã danh mục</th>
						<th>Hình ảnh</th>
						<th>Giá</th>
						<th>Giảm giá</th>
						<th>Chỉnh sửa</th>
						<th>Xóa</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$sql = "SELECT * FROM products ORDER BY id DESC";
						$result = mysqli_query($conn,$sql);

						if ($result)
						{
							while ($row = mysqli_fetch_assoc($result))
							{
								if ($row['image'] == null || $row['image'] == '')
								{
                                	$thumbImage = "https://via.placeholder.com/100?text=No+Image";
		                        } else {
		                            $thumbImage = "../" . $row['image'];
		                        }
					?>
								<tr>
									<td><?php echo $row['id']; ?></td>
									<td><?php echo htmlspecialchars($row['name']); ?></td>
									<td><?php echo $row['category_id']; ?></td>
									<td>
										<img src="<?php echo $thumbImage; ?>" alt="Ảnh sản phẩm">
									</td>
									<td><?php echo number_format($row['price'], 0, ',', '.'); ?>₫</td>
									<td><?php echo $row['saleprice'] ? $row['saleprice'] . '%' : '-'; ?></td>

									<td>
										<a href="product-edit.php?idProduct=<?php echo $row['id']; ?>" title="Chỉnh sửa">
                                            <i class="fa fa-pencil fa-lg"></i>
                                        </a>
									</td>

                        			<td>
                        				<a href="product-delete.php?idProducts=<?php echo $row['id']; ?>" title="Xóa" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                            <i class="fa fa-trash-o fa-lg"></i>
                                        </a>
                        			</td>
								</tr>
					<?php
							}
						} else {
                            echo "<tr><td colspan='8'>Không có sản phẩm nào.</td></tr>";
                        }
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>
