<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Admin - Settings
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/settings/settings.css"/>
    <script src="resources/scripts/settings/settings.js"></script>
</head>
<body>


    <div class="main-cont">
    <?php
        include("partials/nav.php");
    ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Settings
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont" id="set-content-cont">
            <?php 
                include("partials/settings/settings.php");       
            ?>
        </div>
    </div>

    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>