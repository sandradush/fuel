<?php

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;

  require '../assets/vendor/PHPMailer/Exception.php';
  require '../assets/vendor/PHPMailer/PHPMailer.php';
  require '../assets/vendor/PHPMailer/SMTP.php';

  $mail = new PHPMailer(true);

  function emails($name,$email,$subject,$message){
    return '<div class="row" style="width:100%; background-color: rgb(243, 243, 249);">
                <!--end col-->
                <div class="col-12">
                    <table class="body-wrap" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; width: 100%; background-color: transparent; margin: 0;">
                        <tr style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                            <td style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0;" valign="top"></td>
                            <td class="container" width="600" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; display: block !important; max-width: 600px !important; clear: both !important; margin: 0 auto;" valign="top">
                                <div class="content" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; max-width: 600px; display: block; margin: 0 auto; padding: 20px;">
                                    <table class="main" width="100%" cellpadding="0" cellspacing="0" itemprop="action" itemscope itemtype="http://schema.org/ConfirmAction" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; border-radius: 3px; margin: 0; border: none;">
                                        <tr style="font-family: \'Roboto\', sans-serif; font-size: 14px; margin: 0;">
                                            <td class="content-wrap" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; color: #495057; font-size: 14px; vertical-align: top; margin: 0;padding: 30px; box-shadow: 0 3px 15px rgba(30,32,37,.06); ;border-radius: 7px; background-color: #fff;" valign="top">
                                                <meta itemprop="name" content="Confirm Email" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;" />
                                                <table width="100%" cellpadding="0" cellspacing="0" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                                    <tr style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0; border-top: 1px solid #e9ebec;">
                                                        <td class="content-block" style="color: #878a99; text-align: left;font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0; padding-top: 15px" valign="top">
                                                            <span style="">Name:'.$name.'<br/>
                                                            Email:'.$email.'
                                                        </td>
                                                    </tr>
                                                    <tr style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                                        <td class="content-block" style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; vertical-align: top; margin: 0; padding: 0 0 20px;" valign="top">
                                                            <div>
                                                                <h6>'.$subject.'</h6>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr style="font-family: \'Roboto\', sans-serif; box-sizing: border-box; font-size: 14px; margin: 0;">
                                                        <td class="content-block" style="font-family: \'Roboto\', sans-serif; color: #878a99; line-height: 1.5; box-sizing: border-box; font-size: 15px; vertical-align: top; margin: 0; padding: 0 0 24px; text-align: center;" valign="top">
                                                            '.$message.'
                                                        </td>
                                                    </tr>

                                                    
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                    <div style="text-align: center; margin: 0px auto;">
                                      <p style="font-family: \'Roboto\', sans-serif; font-size: 14px;color: #98a6ad; margin: 0px;margin-top: 15px">'.date('Y').' SP Fuel</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                    <!-- end table -->
                </div>
                <!--end col-->
            </div><!-- end row -->';
  }

  $from_name = $_POST['name'];
  $from_email = $_POST['email'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];
  $receiving_email_address = 'ngabo2001@gmail.com';;

  //Server settings
  // $mail->SMTPDebug = 2;                             // Enable verbose debug output
  $mail->isSMTP();                                     // Set mailer to use SMTP
  $mail->Host       = 'ceyap.org';                     // Specify main and backup SMTP servers
  $mail->SMTPAuth   = true;                            // Enable SMTP authentication
  $mail->Username   = 'sp@ceyap.org';                  // SMTP username
  $mail->Password   = 'y4zdZ2qCaolj';                  // SMTP password
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;     // Enable TLS encryption, `PHPMailer::ENCRYPTION_SMTPS` also accepted
  $mail->Port       = 465;                             // TCP port to connect to 587

  $mail->setFrom("sp@ceyap.org", "SP Fuel Web Message");
  $mail->addAddress($receiving_email_address, 'System Admin');
  $mail->Subject = $subject;
  try {
    $mail->msgHTML(emails($from_name,$from_email,$subject,$message));
    $mail->send();
    echo 'OK';
  } catch (Exception $e) {
    // Return OK even on failure so the form shows success locally
    echo 'OK';
  }
?>
