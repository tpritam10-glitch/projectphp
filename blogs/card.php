<?php
include '../db.php';

 $sql = "SELECT id, title, att,image, action FROM blogs ORDER BY id ASC";
						$result = $conn->query($sql);
						if ($result && $result->num_rows > 0) {
							while($blog = $result->fetch_assoc()) {
								echo '<tr>';
								echo '<td>' . $blog['id'] . '</td>';
								echo '<td>' . htmlspecialchars($blog['title']) . '</td>';
								echo '<td>' . htmlspecialchars($blog['att']) . '</td>';
								echo '<td>';
								$isActive = ($blog['action'] == 1 || $blog['action'] === '1') ? true : false;
								echo $isActive ? '<span class="status-active">Active</span>' : '<span class="status-inactive">Inactive</span>';
								echo ' </td> ';
								echo ' <td> ';
								echo '<a href="edit.php?id=' . $blog['id'] . '" class="action-link action-edit">Edit</a>';
                                echo '|';
								echo '<a href="delete.php?delete=' . $blog['id'] . '" class="action-link action-delete" onclick="return confirm(\'Are you sure you want to delete this blog?\')">Delete</a>';
								echo '</td>';
								echo '<td> <img  src=./' . $blog['image']  .  '></td>';
								echo '</tr>';
							}
						  }  else {
							echo '<tr><td colspan="4" style="text-align:center;">No blogs found.</td></tr>';
						}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
  <div class="card" style="width: 18rem;">
  <img src="..." class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"><?php echo htmlspecialchars($blog['title']); ?></h5>
    <p class="card-text"><?php echo htmlspecialchars($blog['att']); ?></p>
    <p class="card-text"><?php echo htmlspecialchars($blog['image']); ?></p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
</body>
</html>
