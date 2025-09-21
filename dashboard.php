<?php 
// session_start();
// if(!isset($_SESSION['password'])){
//   header('location: ../register.php');
// }
include './db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>E-commerce Dashboard new</title>
	<link rel="stylesheet" href="./blogs/dashboard.css">
</head>
<body>
	<div class="dashboard-container">
		<!-- Sidebar -->
		 <aside class="sidebar">
        <h2>Dashboard</h2>
        <nav>
            <ul>
                <li><a class="aa" href="#">Home</a></li>
                <li><a class="aas" href="./blogs/s.php">Blog</a></li>
				  <li><a class="aas" href="./profile/index.php">Profile</a></li>
            </ul>
        </nav>
    </aside>
		<!-- Main Content -->
		<main class="main">
			<header>
				<h1>Welcome, Admin</h1>
			</header>
			<section class="cards">
				<div class="card">
					<h3>Users</h3>
					<p>128</p>
				</div>
				<div class="card">
					<h3>Sales</h3>
					<p>$2,540</p>
				</div>
				<div class="card">
					<h3>Orders</h3>
					<p>76</p>
				</div>
			</section>
			<section class="products-section">
				<h2>Product Details</h2>
				<table class="products-table">
					<thead>
						<tr>
							<th>Image</th>
							<th>Name</th>
							<th>Category</th>
							<th>Price</th>
							<th>Stock</th>
							<th>Status</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$sql = "SELECT id, title, att, action FROM blog ORDER BY id ASC";
                        $result = $conn->query($sql);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . $row['id'] . '</td>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['att']) . '</td>';
                                echo '<td>' . ($row['action'] == 1 ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>') . '</td>';
                                echo '<td>';
                                echo '<a href="edit.php?id=' . $row['id'] . '" class="action-link action-edit">Edit</a> ';
                                echo '<a href="./blogs/delete.php?delete=' . $row['id'] . '" class="action-link action-delete" onclick="return confirm(\'Are you sure you want to delete this blog?\')">Delete</a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center;">No blogs found.</td></tr>';
                        }
						?>
					</tbody>
				</table>
			</section>
			<button class="logout-btn" onclick="window.location.href='./logout.php'">Logout</button>
		</main>
	</div>
</body>
</html>
