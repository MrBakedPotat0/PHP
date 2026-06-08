<?php
$visitor_name = stripcslashes($_POST['name']);
$visitor_email = stripcslashes($_POST['email']);
$visitor_phone = stripcslashes($_POST['phone']);
$visitor_notes = stripcslashes($_POST['notes']);

$email_header = "From: projects@one-small-planet.us\n"
 . "Reply-To: " . $visitor_email;
 $email_body = "CIS 225 resume msg\n\n"
  . "Name: $visitor_name\n"
 . "Email: $visitor_email\n"
 . "Phone: $visitor_phone\n"
 . "Notes: $visitor_notes\n";

  if (mail("projects@one-small-planet.us", "CSIS 133 email", $email_body, $email_header)) {
    print '<html><body style="background-image: url(\'contact-background.png\');">';
    print '<style>a:link, a:visited { color:#888800 }</style>';
    print '<div style="color: white; width:60%; margin:44px auto; padding:20px; background:#008080; border-radius:10px;">';
    print '<p style="font-size:1.1em; font-family:Raleway;">';
    print '<h2 style="color: white; font-family: Raleway;">Contact Information Sent</h2>';
    print '<p>Thank you for contacting me.</p>';
    print '</div></body></html>'; 
  } else {
    print '<p>Sorry, your message could not be sent.</p>';
  }
    ?>