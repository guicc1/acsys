<!--  All -->
    
<?php

    include_once("../conn.php");

    clearstatcache();

    if(isset($_SESSION["ClientID"])){

        $clientid = $_SESSION["ClientID"];
        $_SESSION["clientid"] = $clientid;

        $select = "SELECT * FROM `accounts` WHERE `ClientID` = '$clientid'";
        $result = mysqli_query($conn, $select);

        if($result){
            $row = mysqli_fetch_assoc($result);
            $clientid = $row["ClientID"];

            $_SESSION["ClientID"] = $clientid;
            ?>
                <div class="top">
                    <span> <?php echo $row["Lastname"];?>'s Businesses </span>
                </div>

                <div>
                    <?php
                        $selbus = "SELECT *, count(`BranchCode`) AS `branches` FROM `businessprofile` WHERE `ClientID` = '$clientid' GROUP BY `BusinessID`";
                        $resbus = mysqli_query($conn, $selbus);

                        if($resbus){
                            if(mysqli_num_rows($resbus) > 0){

                                while($row = mysqli_fetch_assoc($resbus)){
                                    $bussid = $row["BusinessID"];
                                    ?>
                                        <div class="dropdown">
                                            <div class="drop-head">
                                                <span id="buss-name">
                                                    <?php 
                                                        echo $row["BusinessName"];
                                                    ?>
                                                </span>

                                                <span id="branch">
                                                    Branches: <?php echo $row["branches"]; ?>
                                                </span>

                                                <span id="toggle">
                                                </span>
                                            </div>

                                            <div class="drop-body">
                                                <p id="title">
                                                    Branch Codes
                                                </p>    
                                                <div id="opt">
                                                    <?php
                                                        $selbr = "SELECT `BranchCode`, `BranchAddress` FROM `businessprofile` WHERE `BusinessID` = '$bussid'";
                                                        $resbr = mysqli_query($conn, $selbr);

                                                        if($resbr){
                                                            while($row = mysqli_fetch_assoc($resbr)){
                                                                $code = $row["BranchCode"];
                                                                $add = $row["BranchAddress"];
                                                            ?>
                                                                <span id="<?=$code;?>" data-busid="<?=$bussid ?>" class="opt">
                                                                    <span><?= $code ?></span>
                                                                    <span class="add" id="<?=$code;?>"><?= $add ?></span>
                                                                </span>
                                                            <?php
                                                            }
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                }
                            }else{
                                ?>
                                    <p style="padding: .4rem; text-align: center; font-size: .8rem; position: relative;">
                                        No business profile yet
                                    </p>
                                <?php
                            }
                        }
                    ?>
                </div>
            <?php
        }else{
            ?>
                <div class="top">
                </div>
                <div>
                    <span style="text-align: center; width: 100%; display: block; font-size: .8rem; padding: .4rem 0;"> An error occured, contact support. </span>
                </div>
            <?php
        }
    }else{
        ?>
            <div class="top">
                <span> No business registered  </span>
            </div>
            <div>
                <span style="text-align: center; width: 100%; display: block; font-size: .8rem; padding: .4rem 0;"> Add a business first on business profile </span>
            </div>
        <?php
    }
?>

