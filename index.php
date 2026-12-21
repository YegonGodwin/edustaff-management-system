<?php 
$message='';

if(isset($_POST['login'])){
    $username=$_POST['user'];
    $password=$POST['pass'];

    if($username==''||$password==''){
        echo $message." please enter both username and password";
    }
    else{
        echo $message." submitted for login";
    }
}
// echo "Hello world!"
?>

<HTML>
    <head></head>
    <body>
        <?php ?>
        <form action="" method="post">
            <input type="text" name="user" id="" placeholder="Enter username"></br></br>
            <input type="password" name="pass" id="" placeholder="Enter password"></br></br>
            <input type="submit" name="login" value="Login">
        </>
    </body>
</HTML>