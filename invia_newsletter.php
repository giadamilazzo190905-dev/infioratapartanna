<?php
$subject = "Novità sull'Infiorata di Partanna";
$message = "Ciao!\n\nEcco le ultime novità sull'Infiorata di Partanna.\n\nA presto!\nLo Staff Infiorata";
$headers = "From: infioratadipartanna@gmail.com; // modifica con la tua email

$emails = file('iscritti.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach($emails as $email){
    mail($email, $subject, $message, $headers);
}

echo "Email inviate a tutti gli iscritti!";
?>
