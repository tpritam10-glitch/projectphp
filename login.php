
<?php 
session_start();
include './db.php';
    
    $errorthird = "";
    $errorfourth = '';
     $firstname = '';
      $email = '';
    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
  
       $email = htmlspecialchars($_POST['email']);
       $firstname = htmlspecialchars($_POST['firstname']);

         if($firstname == '') {
            $errorthird = "Enter a name";
         }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errorfourth = "Enter a valid Email";
        }
        if(filter_var($email, FILTER_VALIDATE_EMAIL) && !$email == '' && !$firstname == ''){
          
            $sql = "SELECT * FROM users WHERE email ='$email' and firstname='$firstname'";
            $result = $conn->query($sql);
            $row= $result->fetch_assoc();
            if(isset($row)){
                
                  $_SESSION['email'] = $email;
                  $_SESSION['firstname'] =$firstname;
                  header("location: ./dashboard.php");
                    // header("location: ./login.php");
            }

          
        }


    } ?>  
          <h1>Login page</h1> 
         <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">    
         <label for="firstname">Firstname :</label><br>
         <input type="text" id ="firstname" name="firstname"><br>
         <p style ="color:red;"> <?php echo $errorthird?></p>
         <label for="email">Email :</label><br>
        <input type="email" id ="email" name ="email"><br>
        <p style ="color:red;"> <?php echo $errorfourth?></p> 
        <input type="submit" value="Submit">
        </form>

        <style>



