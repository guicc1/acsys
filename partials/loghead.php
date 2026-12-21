
<!-- connection ng jquery, ginawa natin silang local para
kahit wala net user ganun parin font at working ang jquery -->

<link rel="stylesheet" href="../../resources/fonts/fonts.css" />
<script src="../../resources/jquery/jquery.js"></script>

<link rel="icon" type="image/x-icon" href="../../assets/acsys-white.ico"/>

<!-- main css kahit anong trip dito, this is main pang global kumbaga -->
<!-- pero wag i-overwhelm ng content para di mahirap mag-debug -->

<link rel="stylesheet" href="../../resources/styles/main.css" />
<script src="../../resources/scripts/main.js"></script>

<!-- links for css -->

<!-- For Remind/Pop-up Notif -->

<link rel="stylesheet" href="../../resources/styles/remind/remind.css" />
<script src="../../resources/scripts/remind/remind.js"></script>

<!-- For Login & Registration -->

<link rel="stylesheet" href="../../resources/styles/logreg/logreg.css" />
<script src="../../resources/scripts/logreg/logreg.js"></script>


<!-- For Login & Registration Modal -->

<link rel="stylesheet" href="../../resources/styles/logreg/modal.css" />
<script src="../../resources/scripts/logreg/modal.js"></script>

<!-- reg script -->

<script src="../../resources/scripts/logreg/reg.js"></script>

<!-- loading gif -->
<link rel="stylesheet" href="../../resources/styles/logreg/load.css" />

<!-- reg new modal -->
<link rel="stylesheet" href="../../resources/styles/logreg/regmodal.css" />

<?php
    include("conn.php");

    clearstatcache();

    if(isset($_SESSION["alpha"])){
        if($_SESSION["alpha"] === "accepted"){
            ?>
                <style>
                    div.alpha{
                        display: none;
                    }
                </style>
            <?php
        }
    }
?>
<!--  -->
<div class="remind">
    <div class="remind-tab">
        <span id="icon"></span>
        <span id="message"> Message here </span>
    </div>
</div>

<div class="loading">
    <div class="load">
        <span id="gif">
            <img src="/assets/loading/load-logo-gif-no-bg.gif" alt="">
        </span>
        <span id="load-text" style="display:block; text-align: center; width: 100%;"> Loading...</span>
    </div>
</div>