<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="myStyle.css?<?= time(); ?>">
    <title>Registration</title>
</head>

<body>
    <?php
    include_once("commonCode.php");
    navigatorBar("Registration", $lang);
    if (isset($_POST["username"], $_POST["emailAddress"], $_POST["fullName"], $_POST["age"], $_POST["homeAddress"], $_POST["psw"], $_POST["pswAgain"])) {
        if ($_POST["psw"] != $_POST["pswAgain"]) {
            print("Passwords are not the same");
        } else {
            print("We are processing your request");
            $userisOkToBeCreated = true;
            $fileUser = fopen("User.csv", "r");

            while (!feof($fileUser)) {
                $anotherUser = fgets($fileUser);
                $userDataArray = explode(";", $anotherUser);

                if (count($userDataArray) == 6) {
                    print($userDataArray[0] . "<br>");
                    if ($_POST["username"] == $userDataArray[0]) {
                        $userisOkToBeCreated = false;
                        break;
                    }
                }
            }
            if ($userisOkToBeCreated) {
                $fileUser = fopen("User.csv", "a");
                $hashedPassword = password_hash($_POST["psw"], PASSWORD_BCRYPT);
                $newUserData = $_POST["username"] . ";" . $hashedPassword . ";" . $_POST["emailAddress"] . ";" . $_POST["fullName"] . ";" . $_POST["age"] . ";" . $_POST["homeAddress"] . "\n";
                fputs($fileUser, $newUserData);
                print("Done.We saved your data");
            } else {
                print("Sorry.Username is already taken");
            }
        }
    } else {

    ?>
        <main class="registerPage">
    <h1>Registration form</h1>
    <form method="POST" id="registrationForm">
        <div class="row">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="row">
            <label for="emailAddress">Your email address</label>
            <input type="email" id="emailAddress" name="emailAddress" required>
        </div>
        <div class="row">
            <label for="psw">Password</label>
            <input type="password" id="psw" name="psw" required>
        </div>
        <div class="row">
            <label for="pswAgain">Password again</label>
            <input type="password" id="pswAgain" name="pswAgain" required>
        </div>
        <div class="row">
            <label for="fullName">Your full name</label>
            <input type="text" id="fullName" name="fullName" required>
        </div>
        <div class="row">
            <label for="age">Your age</label>
            <input type="number" id="age" name="age" min="1" max="120" required>
        </div>
        <div class="row full">
            <label for="homeAddress">Your home address</label>
            <input type="text" id="homeAddress" name="homeAddress" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <?php
    }
    ?>
</body>

</html>