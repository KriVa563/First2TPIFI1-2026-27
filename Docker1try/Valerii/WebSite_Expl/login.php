<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyle.css?<?= time(); ?>">
    <title>Document</title>
</head>
<body>
    <?php
    include_once("commonCode.php");
    navigatorBar("Login", $lang);

    if (isset($_POST["username"],$_POST["psw"])){
        $fileUser=fopen("User.csv","r");
        $flagUserLoggedIn= false;
        while(!feof($fileUser))
            {
            $newUserFromFile =fgets($fileUser);
            $currentUserData =explode(";",$newUserFromFile);
            if(count($currentUserData)==6){
                if (($_POST["username"]==$currentUserData[0]) && (password_verify($_POST["psw"],$currentUserData[1])))
                 {
                    $flagUserLoggedIn= true;
                    break;
                 }
            }  
        }
        if ($flagUserLoggedIn)
            {
                print ("Username and password are matching.Welcome back to our website!");
            
    }
    else{ print("Wrong username or password");}
    }else{
        ?>
     <main class="registerPage">
    <h1>Registration form</h1>
    <form method="POST" id="registrationForm">
        <div class="row">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="row">
            <label for="psw">Password</label>
            <input type="password" id="psw" name="psw" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <?php
    }
    ?>
</body>
</html>