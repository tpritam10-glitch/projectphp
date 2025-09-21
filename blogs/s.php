<?php 
// session_start();
// if(!isset($_SESSION['password'])){
//   header('location: ../register.php');
// }
include '../db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-commerce Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="blogs.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php  include './sidebar.php' ?>
        <!-- Main Content -->
        <main class="main">
            <section class="blogs-header">
                <h2>All Blogs</h2>
                <button class="add-blog-btn"><a href="./add.php">+ Add Blog</a></button>
            </section>
            <section>
                <table class="products-table blogs-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Attribute</th>
                            <th>Active</th>
                            <th>Action</th>
                            <th>Image</th>
                
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // $sql = "SELECT * FROM blog ";
                        //$result = $conn->query($sql);
                        // while($row = $result->fetch_assoc()){
                        $sql = "SELECT id, title, att,image, action FROM blog ORDER BY id ASC";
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
                                   //  <a href ="./edit.php?id=<?php echo $row['id'];
                                echo '<a href="./delete.php?delete=' . $row['id'] . '" class="action-link action-delete" onclick="return confirm(\'Are you sure you want to delete this blog?\')">Delete</a>';
                                echo '<td> <img src="' . $row['image'] . '"height=50px"></td>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="5" style="text-align:center;">No blogs found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>

                <div class="blogs-pagination">
                    <button class="pagination-btn">Previous</button>
                    <button class="pagination-btn next">Next</button>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
