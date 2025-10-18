<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
	<title>Verify</title>
	<link rel="stylesheet" type="text/css" href="style.css" />
	<style>
		body
		{
			background-color: powderblue;
		}
	</style>
</head>
<body>
	<div id = "header">
	    <a href="index.php"><img src="images/logo/logo1.png" height="70" width="70" style = "float: left;"/></a>
	    	
	    	
	    </div>

	    	<div id = "" style = "margin: 5px 0px 5px 0px;">
				<div id = "" style = "margin:100px; margin-left: 23%; text-align: center; width: 50%; background-color: white;  opacity: 0.9; border-radius: 20px;height: 100px;
">
					<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'vendor/autoload.php';

						if(isset($_POST['verify']))
						{
							$email = $_POST['email'];
							$sql = "SELECT * FROM `student_info` WHERE email = '$email'";
			$db = mysqli_connect("localhost", "yeasherarafath","@*yeasherarafath#", "users");
			$result = mysqli_query($db, $sql);
			
	    $ok = mysqli_fetch_array($result);
	    if(!$ok)
			{
				echo "Email Not Found";
			}
			else
			{
				$v_c = rand(100000,999999);
	    //echo $ok['password'].'<br>'.'random '.$v_c.'<br>';
	    $updt = "UPDATE student_info SET verification_code='$v_c' WHERE email='$email'";

	    if (mysqli_query($db, $updt)) {



$mail = new PHPMailer;
//$mail->SMTPDebug = 3;                               // Enable verbose debug output
$mail->isSMTP();                                      // Set mailer to use SMTP
$mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
$mail->SMTPAuth = true;                               // Enable SMTP authentication
$mail->Username = 'pivotappuser@gmail.com';                 // SMTP username
$mail->Password = 'Pivotappuser@gmail.com1';                           // SMTP password
$mail->SMTPSecure = 'ssl';                            // Enable TLS encryption, `ssl` also accepted
$mail->Port = 465;                                    // TCP port to connect to
$mail->SMTPDebug = 3;
$mail->setFrom('pivotappuser@gmail.com', 'Boipori Support');
$mail->addAddress($email, 'BoiPori User');     // Add a recipient
// $mail->addAddress('ellen@example.com');               // Name is optional
// $mail->addReplyTo('info@example.com', 'Information');
// $mail->addCC('cc@example.com');
// $mail->addBCC('bcc@example.com');
// $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
// $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
$mail->isHTML(true);                                  // Set email format to HTML
$mail->Subject = 'Account Verification Code';
$mail->Body    = '


<!DOCTYPE html PUBLIC -//W3C//DTD XHTML 1.0 Transitional//EN http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd>
<html xmlns=http://www.w3.org/1999/xhtml>
<head>
  <meta name=viewport content=width=device-width, initial-scale=1.0 />
  <meta http-equiv=Content-Type content=text/html; charset=UTF-8 />
  <title>Verify your email address</title>
  <style type=text/css rel=stylesheet media=all>
    /* Base ------------------------------ */
    *:not(br):not(tr):not(html) {
      font-family: Arial, Helvetica Neue, Helvetica, sans-serif;
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
    }
    body {
      width: 100% !important;
      height: 100%;
      margin: 0;
      line-height: 1.4;
      background-color: #F5F7F9;
      color: #839197;
      -webkit-text-size-adjust: none;
    }
    a {
      color: #414EF9;
    }
    /* Layout ------------------------------ */
    .email-wrapper {
      width: 100%;
      margin: 0;
      padding: 0;
      background-color: #F5F7F9;
    }
    .email-content {
      width: 100%;
      margin: 0;
      padding: 0;
    }
    /* Masthead ----------------------- */
    .email-masthead {
      padding: 25px 0;
      text-align: center;
    }
    .email-masthead_logo {
      max-width: 400px;
      border: 0;
    }
    .email-masthead_name {
      font-size: 16px;
      font-weight: bold;
      color: #839197;
      text-decoration: none;
      text-shadow: 0 1px 0 white;
    }
    /* Body ------------------------------ */
    .email-body {
      width: 100%;
      margin: 0;
      padding: 0;
      border-top: 1px solid #E7EAEC;
      border-bottom: 1px solid #E7EAEC;
      background-color: #FFFFFF;
    }
    .email-body_inner {
      width: 570px;
      margin: 0 auto;
      padding: 0;
    }
    .email-footer {
      width: 570px;
      margin: 0 auto;
      padding: 0;
      text-align: center;
    }
    .email-footer p {
      color: #839197;
    }
    .body-action {
      width: 100%;
      margin: 30px auto;
      padding: 0;
      text-align: center;
    }
    .body-sub {
      margin-top: 25px;
      padding-top: 25px;
      border-top: 1px solid #E7EAEC;
    }
    .content-cell {
      padding: 35px;
    }
    .align-right {
      text-align: right;
    }
    /* Type ------------------------------ */
    h1 {
      margin-top: 0;
      color: #292E31;
      font-size: 19px;
      font-weight: bold;
      text-align: left;
    }
    h2 {
      margin-top: 0;
      color: #292E31;
      font-size: 16px;
      font-weight: bold;
      text-align: left;
    }
    h3 {
      margin-top: 0;
      color: #292E31;
      font-size: 14px;
      font-weight: bold;
      text-align: left;
    }
    p {
      margin-top: 0;
      color: #839197;
      font-size: 16px;
      line-height: 1.5em;
      text-align: left;
    }
    p.sub {
      font-size: 12px;
    }
    p.center {
      text-align: center;
    }
    /* Buttons ------------------------------ */
    .button {
      display: inline-block;
      width: 200px;
      background-color: #414EF9;
      border-radius: 3px;
      color: #ffffff;
      font-size: 15px;
      line-height: 45px;
      text-align: center;
      text-decoration: none;
      -webkit-text-size-adjust: none;
      mso-hide: all;
    }
    .button--green {
      background-color: #28DB67;
    }
    .button--red {
      background-color: #FF3665;
    }
    .button--blue {
      background-color: #414EF9;
    }
    /*Media Queries ------------------------------ */
    @media only screen and (max-width: 600px) {
      .email-body_inner,
      .email-footer {
        width: 100% !important;
      }
    }
    @media only screen and (max-width: 500px) {
      .button {
        width: 100% !important;
      }
    }
  </style>
</head>
<body>
  <table class=email-wrapper width=100% cellpadding=0 cellspacing=0>
    <tr>
      <td align=center>
        <table class=email-content width=100% cellpadding=0 cellspacing=0>
          <!-- Logo -->
          <tr>
            <td class=email-masthead>
              <a class=email-masthead_name>Projectya.cf</a>
            </td>
          </tr>
          <!-- Email Body -->
          <tr>
            <td class=email-body width=100%>
              <table class=email-body_inner align=center width=570 cellpadding=0 cellspacing=0>
                <!-- Body content -->
                <tr>
                  <td class=content-cell>
                    <h1>Verify your email address</h1>
                    <p>Thanks for Using Projectya! We are excited to have you as an early user.</p>
                    <!-- Action -->
                    <table class=body-action align=center width=100% cellpadding=0 cellspacing=0>
                      <tr>
                        <td align=center>
                          <div>
                            <!--[if mso]><v:roundrect xmlns:v=urn:schemas-microsoft-com:vml xmlns:w=urn:schemas-microsoft-com:office:word href={{action_url}} style=height:45px;v-text-anchor:middle;width:200px; arcsize=7% stroke=f fill=t>
                            <v:fill type=tile color=#414EF9 />
                            <w:anchorlock/>
                            <center style=color:#ffffff;font-family:sans-serif;font-size:15px;>Verify Email</center>
                          </v:roundrect><![endif]-->
                          <div class=button button--powderblue>Your Verification Code</div>
                            <div class=button button--blue>'.$v_c.'</div>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <p>Thanks,<br>Boipori Project Team</p>
                    <!-- Sub copy -->
                    <table class=body-sub>
                      <tr>
                        <td>
                          <p class=sub>If you’re having trouble Verifying. <a href=projectya.cf/contact.php>Contact Us</a>.
                          </p>
                          <p class=sub><a href=projectya.cf>BOIPORI</a></p>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td>
              <table class=email-footer align=center width=570 cellpadding=0 cellspacing=0>
                <tr>
                  <td class=content-cell>
                    <p class=sub center>
                      Team Projectya
                      <br>Dhaka, Bangladesh
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
';
//$mail->AltBody = 'Hello brother how are you this email is send form phpmailer library its very easy!</';
if(!$mail->send()) {
    echo 'Message could not be sent.';
    echo 'Mailer Error: ' . $mail->ErrorInfo;
} else {
    echo 'Message has been sent to <font face=arial color=red> '.$email.'</font>';
}


   // echo "Verification Mail Send";
    echo "<form action='verify_check.php' method='POST'>
						<div id = 'l1'>Verification Code : <input type='number' name='vvcc'/></div>
					<div id = 'l1'>Email<input type='text' name='email' value='$email'/></div>
						<div id = 'l1'><input type='submit' name='V_check' value='Verify Code'/></div>
	
	
	
</form>
						";



} else {
    echo "Error updating record: " . mysqli_error($db);
}
			}
	    


						}


				
				else
						{
							echo"<div id = 'title'><b>Verification</b></div>
					<form action='verify.php' method='POST'>
						<div id = 'l1'>Email : <input type='email' name='email'/></div>
						
							<div style='float: left; padding-left: 70px;'>

						</div>

						<div id = 'l1'><input type='submit' name='verify' value='Send Code' style='float: right; border: 1px solid #e7e2e2; font-size: 15px;' /></div>
					</form>
				</div>";
						}
					?>
				</div>
			</div>
	    <div id = "footer">
	    	<strong>Library Management System</strong>
	    	<br />
	    	<strong>Dhaka Polytechnic Institute</strong>
	    	<br />
	    	<strong>All Rights Reserves (<?php echo "2017 - ".date("Y"); 
	    	
	    	?>)</strong>
	    </div>


</body>
</html>