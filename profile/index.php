
<?php 
include '../db.php';
session_start();
$errorfirstname= '';
$errorlastname = '';
$erroremail = '';
$email = $_SESSION['email'];
$firstname = $_SESSION['firstname']??'';
$lastname = $_SESSION['lastname']??'';
$sql = "SELECT * FROM users WHERE email='$email'";
$results = $conn->query($sql);
if($results->num_rows > 0){
    $row = $results->fetch_assoc();
    $id = $row['id'];
     $firstname = $row['firstname'];
      $lastname = $row['lastname'];
     $email = $row['email'];
    } else {
    echo "No record found";
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
	$firstname = htmlspecialchars($_POST['firstname']);
	$lastname = htmlspecialchars($_POST['lastname']);
	$email = htmlspecialchars($_POST['email']);

	if($firstname == ''){
		$errorfirstname = "The firstname is required";
	}
	if($lastname == ''){
		$errorlastname = "The lastname is required";
	}
	if($email == ''){
		$erroremail = "The email is required";
	}

	if(!$firstname == '' && !$lastname == '' && !$email == '') {
		$sql = "UPDATE users SET firstname='$firstname', lastname='$lastname', email='$email' WHERE id='$id'";
		$results = $conn->query($sql);
		if($results === TRUE){

              header('Location: ./index.php');
            exit;
		}
	}
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title> Recent Activities</title>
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
				<form action="" method="post" class="add-blog-form add-blog-form-grid">
					
					<div class="form-group">
						<label for="title"><i class="fa-solid fa-heading"></i> firstname</label>
						<input type="text" value="<?php echo $firstname; ?>" id="title" name="firstname" required placeholder="Enter username...">
					</div>
					<div class="form-group">
						<label for="attr"><i class="fa-solid fa-star"></i> lastname</label>
						<input type="text" value="<?php echo $lastname; ?>" id="attr" name= "lastname" required placeholder="Enter lastname...">
					</div>
					<div class="form-group">
						<label for="active"><i class="fa-solid fa-toggle-on"></i> email</label>
						<input type="email" value="<?php echo $email; ?>" id="active" name="email" required placeholder="Enter your email">
					</div>
					<div style="grid-column: 1 / span 2;">
						<button type="submit" class="add-blog-btn wide"><i class="fa-solid fa-plus"></i> Update</button>
					</div>
				</form>
			</div>
		</main>
	</div>
</body>
</html>

