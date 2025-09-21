<?php
include '../db.php';
$editid = $_GET['id'];

$sql = "SELECT * FROM blog WHERE id='$editid'";
$result = $conn->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $title = $row['title'];
    $attr = $row['att'];
    $active = $row['action'];
}


$titleerror = $desperror = $authorerror = $dateerror = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $dattr = htmlspecialchars(trim($_POST['attr']));
    $active = htmlspecialchars(trim($_POST['active']));
    $filename = $_FILES['image']['name'];
    $filepath = 'uploads/' . $filename;
    if(empty($_FILES['image']['name'])) {
        $filepath = $row['image'];
    } 
    if ($title == '') {
        $titleerror = 'Required Title';
    }
    if ($attr == '') {
        $desperror = 'Required Description';
    }
    if ($active == '') {
        $authorerror = 'Required Author';
    }
    if (!$title == '' && !$attr == '' && !$active == '') {
        if(!empty($_FILES['image']['name'])) {
            unlink($row['image']);
            move_uploaded_file($_FILES['image']['tmp_name'], $filepath);
        }
        $sql1 = "UPDATE blog SET title ='$title', att ='$attr', action ='$active', image ='$filepath' WHERE id='$editid'";
        $result1 = $conn->query($sql1);
        if ($result1 === TRUE) {
            header('location: ./s.php');
            exit();
        }
        else
        {
            echo "Error updating record: " . $conn->error;
        }
}
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="blogs.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include './sidebar.php'; ?>
        <main class="main">
            <div class="add-blog-card">
                <div class="add-blog-header">
                    <h2>Edit Blog</h2>
                </div>
                <form action ="<?php echo $_SERVER['PHP_SELF'] . "?id=" . $editid; ?>" method="post" enctype="multipart/form-data" class="add-blog-form add-blog-form-grid">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? $title); ?>" >
                        <span style="color:#c0392b;"><?php echo $titleerror; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="attr">Attribute</label>
                        <input type="text" id="attr" name="attr" value="<?php echo htmlspecialchars($_POST['attr'] ?? $attr); ?>" >
                        <span style="color:#c0392b;"><?php echo $desperror; ?></span>
                    </div>
                    <div class="form-group">
                        <label for="action">Active Status</label>
                        <select id="action" name="active">
                            <option value="1" <?php if(($action ?? 0) == 1 || (isset($_POST['action']) && $_POST['action'] == 1)) echo "selected"; ?>>Active</option>
                            <option value="0" <?php if(($action ?? 0) == 0 || (isset($_POST['action']) && $_POST['action'] == 0)) echo "selected"; ?>>Inactive</option>
                        </select>
                    </div>
                    	<div class="form-group">
							<input type="file" id="image" name="image" >
							
					</div>
                    <div style="grid-column: 1 / span 2;">
                        <button type="submit" class="add-blog-btn wide">Update Blog</button>
                        <a href="s.php" class="add-blog-btn" style="background:#888; margin-left:10px;">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>