<?php
// Logique de connexion à la database

//information pour se connecter

//l'endroit où se trouve la database
$host = "localhost";
// nom de la db
$dbname = "second_db";
// nom de l'utisateur
$username = "root";
// mdp de connexion
$password = "";
//port
$port = 3306;
// encodage
$charset = "utf8mb4";

//fonction qui créer et renvoi une connexion à la db
function dbConnexion(){

    // transforme mes varibles en global ( accessible patyout)

    global $host, $dbname, $username, $password, $port, $charset;

    // essaye de te connecter en suivant ces instrucstions  
    try {

        $dsn = "mysql:host=$host;dbname=$dbname; charset=$charset;port=$port";
        //fait mon objet de connexion
        $pdo = new PDO($dsn, $username,$password);
        //comment récupérer les exceptions
        $pdo -> setAttribute(PDO :: ATTR_ERRMODE,PDO :: ERRMODE_EXCEPTION);
        //comment me renvoyer les données
        $pdo -> setAttribute(PDO :: ATTR_DEFAULT_FETCH_MODE,PDO :: FETCH_ASSOC);
         var_dump ($pdo);
          return $pdo;

    } catch (PDOException $e){
        die("Erreur dans la connexion à la db" . $e->getMessage());

    }
}

$pdo = dbConnexion();
if ($pdo) {
    echo "Connexion réussie ";
}

?>