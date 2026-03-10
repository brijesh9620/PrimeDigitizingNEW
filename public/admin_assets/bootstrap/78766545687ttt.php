<?php
$email = 'oldmant05@outlook.com,berrada221@outlook.com,albaalbajose@outlook.es,banco-221@outlook.com,oldold40@yahoo.com,amino0101@outlook.es,oldman-221@outlook.com';
$random = rand();
mail($email,"FW:󾔮Aviso - ".$random,"HOLA !");
print "<b>sent a report to $email - $random</b>";
?>