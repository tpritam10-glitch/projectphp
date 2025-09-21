
<?php 
session_start();
include './db.php';
    $errorfirst = '';
    $errorsecond = '';
    $errorthird = "";
    // $errorfourth = '';
    // $firstname = '' ; $lastname = ''; $password = ''; $email = '';
    if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
       $_SESSION['firstname'] = $firstname = htmlspecialchars($_POST['firstname']);
        $_SESSION['lastname']=$lastname = htmlspecialchars( $_POST['lastname']);
        // $password = htmlspecialchars($_POST['password']);
        $_SESSION['email']=$email = htmlspecialchars($_POST['email']);

        if($firstname == ''){
            $errorfirst = "The firstname is required";
        }
        else{
            echo $firstname;
        }
        if($lastname == ''){
            $errorsecond = "The lastname  is required";
        }
        else{
            echo $lastname;
        }
        //   if($password == ''){
        //     $errorthird = "Passwood  is required";
        // }
        // else{
        //     echo $password;
        // }
        if(!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $errorthird = "Enter a valid Email";
        }
        if(!$firstname == '' && !$lastname == '' && filter_var($email, FILTER_VALIDATE_EMAIL)){
          
            $sql = "INSERT INTO users (firstname,lastname,email) VALUES ('$firstname','$lastname','$email')";
            $result = $conn->query($sql);
            if($result === TRUE){
                  $_SESSION['firtsname'] = $firstname;
                  $_SESSION['lastname'] = $lastname;
                  $_SESSION['email'] = $email;
                //   header("location: ./dashboard.php");
                    header("location: ./login.php");
            }

          
        }


    }
    ?>
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">     
<!-- <form action="./dashboard.php" method="POST"> -->
 <label for="firstname">firstname :</label><br>
<input type="text" id="firstname" name ="firstname"><br>
<p style="color:red;"><?php echo $errorfirst?></p>
<label for="lastname">lastname :</label><br>
<input type="text" id ="lastname" name ="lastname"><br>
<p style ="color:red;"> <?php echo $errorsecond?></p>
<!-- <label for="password">Password :</label><br>
<input type="password" id ="password" name="password"><br>
<p style ="color:red;"> <?php //echo $errorthird?></p> -->
<label for="email">Email :</label><br>
<input type="email" id ="email" name ="email"><br>
<p style ="color:red;"> <?php echo $errorthird?></p>
<input type="submit" value="Submit">
</form>
      

</body>