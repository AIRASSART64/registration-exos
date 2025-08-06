<?php
 require_once 'config/database.php';
 var_dump (dbConnexion());


$errors = [];


if ($_SERVER["REQUEST_METHOD"] == "POST") {


// $name = $_POST ["name"];
// $email = $_POST ["email"];
// $password = $_POST ["password"];
// $confPassword = $_POST ["confPassword"];

// récuperation et nettoyage des données

$name = htmlspecialchars(trim($_POST["name"] ?? ''));
$email = htmlspecialchars(trim($_POST["email"] ?? ''));
$password = $_POST["password"];
$confPassword = $_POST["confPassword"];
 
//  valider les données

if (empty($name)) {
    $errors ="nom obligatoire";
 } elseif (strlen($name) < 3){
    $errors[] = "mini 3 caractéres";
 }
 elseif (strlen($name) > 100){
    $errors[] = "max 100 caractéres";
 }

 var_dump ($errors);

 if (empty($email)) {
    $errors[] = "email obligatoire";

 } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors[] ="respectez le format de l'email";
 }


 if (empty($password)) {
    $errors[] = "password required";

 }elseif (strlen($password) < 3){
    $errors[] = "mini 3 caractéres";

 } elseif ($password !== $confPassword) {
    $errors[] ="diffrent from password";
 }

  var_dump ($errors);

}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/registration.css">
    <title>Document</title>
</head>
<body>
    <section>
        <!-- <?php 
        // foreach ( $errors as $error) {

        //     echo $error;
        // }
        ?> -->
       <form action="" method="POST">
                <div class="inputContainer"> 
                     <label for="name">Your name</label>
                    <input placeholder="name" type="text" id="name" name="name"  class="input">
                </div>
                <div class="inputContainer">
                     <label for="email">Your email</label>
                    <input placeholder="email" type="text" id="email" name="email"  class="input">
                </div>
                <div class="inputContainer">
                    <label for="password">Your password</label>
                    <input placeholder="password" type="text" id="password" name="password" class="input">
                </div>
                 <div class="inputContainer">
                    <label for="confPassword">Confirm your password</label>
                    <input placeholder="Password" type="text" id="confPassword" name="confPassword"  class="input">
                </div>

                <div >
                    <input class="buttonSend" type="submit" value="Envoyer">
                </div>
            </form>

   </section>
</body>
</html>


