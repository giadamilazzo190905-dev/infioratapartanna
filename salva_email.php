<?php
if(isset($_POST['email'])) {
    $email = trim($_POST['email']);
    $file = 'iscritti.txt';

    if(!empty($email)){
        file_put_contents($file, $email.PHP_EOL, FILE_APPEND | LOCK_EX);
        echo "Grazie! Ti sei iscritto correttamente.";
    } else {
        echo "Errore: email non valida.";
    }
} else {
    echo "Errore: nessuna email inviata.";
}
?>
