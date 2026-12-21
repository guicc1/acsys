<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Admin - Chart of Accounts
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/coa/coa.css"/>
    <script src="resources/scripts/coa/coa.js"></script>

</head>
<body>


    <div class="main-cont">
    <?php
        include("partials/nav.php");
    ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Chart of Accounts
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont">
            <?php include("partials/coa/coa.php");?>
        </div>
    </div>

    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>