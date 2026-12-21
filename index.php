<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>
        Acsys - Dashboard
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/dash/dash.css" />
    <script src="resources/scripts/dash/dash.js"></script>
</head>
<body>
    <?php
        include("partials/nav.php");
    ?>

    <div class="main-cont">
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Dashboard
                </span>
            </div>
        </div>

        <div class="content-cont">
            <div class="container">
                <div class="dashboard-wrapper">
                    <div class="dashboard-card">
                        <div class="icon-text">
                            <i class="fas fa-calendar-alt"></i>
                            <span class="quote">"Simplify your business accounting with ease"</span>
                        </div>
                        <div class="info-container">
                            <div class="info-box">
                                <div class="label-box">Open Month</div>
                                <div class="date-box">2024-10-31</div>
                            </div>
                            <div class="info-box">
                                <div class="label-box">Closed Month</div>
                                <div class="date-box">2024-09-30</div>
                            </div>
                            <div class="info-box">
                                <div class="label-box">Fiscal Year Start-Month</div>
                                <div class="date-box">1</div>
                                <div class="label-box">Year Beginning</div>
                                <div class="date-box">2024-01-01</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>
