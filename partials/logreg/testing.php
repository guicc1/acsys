<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test symfony email</title>
</head>
<body>
    <?php
    
    include(__DIR__ ."/../../mailer/verif.php");

    $to = "finnjake280@gmail.com";
    $text = "Verification Code: 123456";
    $plain = file_get_contents(__DIR__ . "/../../templates/signup.php");
    $css = file_get_contents(__DIR__ . "/../../resources/styles/templates/signup.css");
    
    // send($to, $text, $plain, $css);
    ?>
</body>
</html>