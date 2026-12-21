<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/dash/dash.css" />
    <script src="resources/scripts/dash/dash.js"></script>
    
    <title>
        Admin - Dashboard
    </title>
</head>
<body>
    <div class="main-cont">
    <?php
        include("partials/nav.php");
    ?>
        <div class="title-cont">
            <div class="page-title">
                <span id="title">
                    Dashboard
                </span>
                <span>
                    
                </span>
            </div>
        </div>

        <div class="content-cont">
           <div class="box graph1">
                <span>Clients</span>
                <canvas id="chart1"></canvas>
           </div>

           <div class="box graph2">
                <span>Bookkeepers</span>
                <canvas id="chart2"></canvas>
           </div>

           <div class="box bot1">
                <span> Most recent system logs </span>

                <?php
                    $select = "SELECT * FROM `actlogs` ORDER BY `Date` LIMIT 10";

                    $result = mysqli_query($conn, $select);

                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                                ?>
                                    <div class="cont">
                                        <div class="logs">
                                            <span>
                                                <sup>Client ID</sup>
                                                <p>
                                                    ABCDEF
                                                </p>
                                            </span>

                                            <span>
                                                <sup>System Section</sup>
                                                <p>
                                                    Books
                                                </p>
                                            </span>

                                            <span>
                                                <sup>Action</sup>
                                                <p>
                                                    Added
                                                </p>
                                            </span>
                                        </div>
                                    </div>
                                <?php
                            }
                        }else{
                            ?>
                                <div class="cont">
                                    <span style="text-align: center"><i>No recent logs yet</i></span>
                                </div>
                            <?php
                        }
                    }
                ?>
           </div>

           <div class="box bot2">

           </div>
        </div>
    </div>


    <?php 
        include("partials/footer.php");
    ?>
</body>
</html>

