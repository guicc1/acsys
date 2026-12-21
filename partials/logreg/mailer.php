<?php

    include("../conn.php");
    include("mailers/regmail.php");

    require "../../vendor/autoload.php";

    use Symfony\Component\Mailer\Transport;
    use Symfony\Component\Mailer\Mailer;
    use Symfony\Component\Mime\Email;
    use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;
    use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

    $dsn = 'smtp://mail-user:mail-pass@host-server:port';

    $transport = Transport::fromDsn($dsn);
    $mailer = new Mailer($transport);

    function send($resp, $subj, $to, $text, $plain, $css){

        global $mailer;

        $convert = new CssToInlineStyles();
        $message = $convert->convert($plain, $css);

        $email = (new Email())
        ->sender("Place your user mail here")
        ->from("Acsys. <Place your user mail here>")
        ->to($to)
        //->cc('cc@example.com')
        //->bcc('bcc@example.com')
        //->replyTo('fabien@example.com')
        //->priority(Email::PRIORITY_HIGH)
        ->subject($subj)
        ->text($text)
        ->html($message);

        try {

            $mailer->send($email);

            echo json_encode([
                "status" => "success", 
                "reply" => $resp . " " . $to
            ]);

        } catch (\Throwable $e) {

            error_log("MAIL ERROR: " . $e->getMessage());

            echo json_encode([
                "status" => "failed",
                "reply" => $e->getMessage()
            ]);
        }
    }

    if(isset($_POST["send"])){

        $email = $_POST["send"];

        $select = "SELECT * FROM `accounts` WHERE `Email` = '$email'";

        $result = mysqli_query($conn, $select);

        if($result){
            if(mysqli_num_rows($result) > 0){
                echo json_encode(["status" => "3", "m" => "An account has been registered with this email. Please use another or login instead.", "t" => "2", "d" => 3000]);
            }else{
                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

                $_SESSION["otp"] = $otp;

                $regtext = regtext($otp);
                $regmail = regmail($otp);
                $regsubj = regsubj();
                $regresp = regresp();

                send(
                    $regresp,
                    $regsubj,
                    $email,
                    $regtext,
                    $regmail,
                    file_get_contents("mailers/reg.css")
                );
            }
        }
    }
?>