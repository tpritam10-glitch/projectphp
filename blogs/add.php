<?php 
// session_start();
// if(!isset($_SESSION['password'])){
//   header('location: ../register.php');
// }
?>
<?php 
include '../db.php';
$errortitle = '';
$errorattr = '';
$erroractive = '';
$imagerror = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
	$title = htmlspecialchars($_POST['title']);
	$attr = htmlspecialchars($_POST['attr']);
	$active = htmlspecialchars($_POST['active']);
	$image = $_FILES['image'];
	// print_r($image);
    $filename = $image['name'];
	$filepath = 'uploads/' . $filename;
	if(!isset($image['name'])) {
		$imagerror = "Image is required";
	}

	if($title == ''){
		$errortitle = "The title is required";
	}
	if($attr == ''){
		$errorattr = "The attribute is required";
	}
	if($active == ''){
		$erroractive = "Active status is required";
	}

	if($title && $attr && $active !== '' && isset($image['name'])) {
		if(move_uploaded_file($image['tmp_name'], $filepath)) {
		
		$sql = "INSERT INTO blog(title, att, action, image) VALUES ('$title', '$attr', '$active', '$filepath')";
		$results = $conn->query($sql);
		if($results === TRUE){
			// echo "<div style='color:green; text-align:center; margin-bottom:16px;'>Blog added successfully!</div>";
              header('Location: s.php');
            exit;
		}
	}
	}	
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Add Blog - Recent Activities</title>
	<link rel="stylesheet" href="dashboard.css">
	<link rel="stylesheet" href="blogs.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
	<div class="dashboard-container">
		<?php include './sidebar.php'; ?>
		<main class="main">
			<div class="add-blog-card">
				<div class="add-blog-header">
					<i class="fa-solid fa-bolt fa-lg"></i>
					<h2>Recent Activities</h2>
				</div>
				<form action="add.php" method="post" enctype="multipart/form-data" class="add-blog-form add-blog-form-grid">
				
					<div class="form-group">
						<label for="title"><i class="fa-solid fa-heading"></i> Title</label>
						<input type="text" id="title" name="title" placeholder="Enter blog title...">
						<?php echo "<span class='error'>$errortitle</span>"; ?>
					</div>
					<div class="form-group">
						<label for="attr"><i class="fa-solid fa-star"></i> Attribute</label>
						<input type="text" id="attr" name="attr" placeholder="e.g. Featured, Popular, Trending">
						<?php echo "<span class='error'>$errorattr</span>"; ?>
					</div>
					<div class="form-group">
						<label for="active"><i class="fa-solid fa-toggle-on"></i> Active Status</label>
						<select id="active" name="active">
							<?php echo "<span class='error'>$erroractive</span>"; ?>
							<option value="1">Active</option>
							<option value="0">Inactive</option>
						</select>
					</div>
						<div class="form-group">
							<input type="file" id="image" name="image" >
							<?php echo "<span class='error'>$imagerror</span>"; ?>
					</div>
					<div style="grid-column: 1 / span 2;">
						<button type="submit" class="add-blog-btn wide"><i class="fa-solid fa-plus"></i> Add Blog</button>
					</div>
				</form>
			</div>
		</main>
	</div>
</body>
</html>
