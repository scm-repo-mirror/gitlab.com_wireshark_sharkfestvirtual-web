<?php

$EmailFrom = "sharkfest-do-not-reply@wireshark.org";
$EmailTo = "angelospmusic@gmail.com";
$Subject = "New Registration Alert Email";
$Email = Trim(stripslashes($_POST['Email'])); 
 

// validation
$validationOK=true;
if (!$validationOK) {
  print "<meta http-equiv=\"refresh\" content=\"0;URL=error.htm\">";
  exit;
}

// prepare email body text

$Body .= "Email: ";
$Body .= $Email;
$Body .= "\n";



// send email 
$success = mail($EmailTo, $Subject, $Body, "From: <$EmailFrom>");

// redirect to success page 
if ($success){
  print "<meta http-equiv=\"refresh\" content=\"0;URL=index.html\">";
}
else{
  print "<meta http-equiv=\"refresh\" content=\"0;URL=error.html\">";
}
?>
