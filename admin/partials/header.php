
<!-- connection ng jquery, ginawa natin silang local para
kahit wala net user ganun parin font at working ang jquery -->

<link rel="stylesheet" href="resources/fonts/fonts.css" />
<script src="resources/jquery/jquery.js"></script>

<link rel="icon" type="image/x-icon" href="assets/acsys-white.png"/>

<!-- main css kahit anong trip dito, this is main pang global kumbaga -->
<!-- pero wag i-overwhelm ng content para di mahirap mag-debug -->

<link rel="stylesheet" href="resources/styles/main.css" />
<script src="resources/scripts/main.js"></script>

<!-- links for css -->

<!-- For Remind/Pop-up Notif -->

<link rel="stylesheet" href="resources/styles/remind/remind.css" />
<script src="resources/scripts/remind/remind.js"></script>

<!-- For Footer -->

<link rel="stylesheet" href="resources/styles/footer/footer.css" />

<!-- For Navigation -->

<link rel="stylesheet" href="resources/styles/nav/nav.css" />
<script src="resources/scripts/nav/nav.js"></script>

<?php
    include("conn.php");

    clearstatcache();

    date_default_timezone_set('Asia/Manila');
    // 

    if(isset($_SESSION["temp"])){
        $_SESSION["user_id"] = $_SESSION["temp"];
    }
    
    if(isset($_SESSION["user_id"])){
        $userid = $_SESSION["user_id"];

        if($userid === "superadmin"){
            ?>
                <script>
                    $( function(){
                        $("ul.btn-bot a#profile").css({"display": "none"});
                    });
                </script>
            <?php
        }else{
            $select = "SELECT * FROM `accounts` WHERE ClientID = '$userid'";
            $profres = mysqli_query($conn, $select);
        
            if($profres){
                if(mysqli_num_rows($profres) > 0){
                    while($row = mysqli_fetch_assoc($profres)){
                        $blob = $row["profpic"];
                        ?>
                            <style>
                                div.navs ul:last-child a span.user{
                                    background-image: url("<?php echo $blob?>");
                                    background-size: 120%;
                                    border-radius: 100%;
                                }
                            </style>
                        <?php
                    }
                }
            }
        }
    }
?>

<div class="remind">
    <div class="remind-tab">
        <span id="icon"></span>
        <span id="message"> Message here </span>
    </div>
</div>

<div class="confirm">
    <div class="conf-box">
        <div class="main-title">
            <span id="icon">
                
            </span>
            <span id="title">
                Title here
            </span>
        </div>
        <div class="body">
            <span id="message">
                Long or short message will be displayed here.
                Maybe a warning or anything.
            </span>
        </div>
        <div class="action">
            <span>
            </span>
            <span class="btn" id="left">
                Cancel
            </span>
            <span class="btn" id="right">
                Confirm
            </span>
        </div>
    </div>
</div>