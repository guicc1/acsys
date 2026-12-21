<?php
    require __DIR__ . "/../vendor/autoload.php";

    use Symfony\Component\Mailer\Transport;
    use Symfony\Component\Mailer\Mailer;
    use Symfony\Component\Mime\Email;
    use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;
    use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

    $dsn = 'smtp://mail-user:mail-pass@host-server:port';

    $transport = Transport::fromDsn($dsn);
    $mailer = new Mailer($transport);

    function send($to, $text, $plain, $css){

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
        ->subject("Sign-up Verification Code - Acsys")
        ->text($text)
        ->html($message);

        try {
            $mailer->send($email);
            echo json_encode(["status" => "success", "reply" => "Email Verification Code has been sent to " . $to]);
        } catch (TransportExceptionInterface $e) {
            echo "Error occured: " . $e->getMessage();
        }
    }
?>