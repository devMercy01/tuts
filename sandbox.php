<?php

//$_SESSIONS
if (isset($_POST['submit'])) {
   
    //cookie for gender 
setcookie('gender', $_POST['gender'], time() + 86400); // 86400 = 1 day


    session_start();
    
    $_SESSION['username'] = $_POST['username'];



header('Location: index.php');
}

//$_COOKIES

?>

<!DOCTYPE html>
<html>
<head>
    <title>php tuts</title>
</head>
<body>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
        <input type="text" name="username">
        <select name="gender" id="">
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
        <input type="submit" name="submit" value="submit" >
    </form>
</body>
</html>