<!--  All-->
<?php
    include_once("../conn.php");

    clearstatcache();

    date_default_timezone_set('Asia/Manila');

    $clientid = $_SESSION["clientid"];
                    
    if(isset($_POST["addID"]) && isset($_POST["busID"])){
        if(!empty($_POST["addID"]) && !empty($_POST["busID"])){

            $addID = $_POST["addID"];
            $busID = $_POST["busID"];

            $_SESSION["busID"] = $busID;
            $_SESSION["brCode"] = $addID;

?>

<div class="summary">
    <div id="recent">
            <?php
                $seledit = "SELECT `edited` FROM `books` WHERE `brcode` = '$addID' AND `bus_id` = '$busID' AND `client_id` = '$clientid' ORDER BY `edited` DESC LIMIT 1";
                $resedit = mysqli_query($conn, $seledit);

                if($resedit){
                    if(mysqli_num_rows($resedit) > 0){
                        $row = mysqli_fetch_assoc($resedit);
                        
                        if($row["edited"] !== NULL && $row["edited"] !== ""){
                            echo date("m/d/Y g:i A", strtotime($row["edited"]));
                        }else{
                            echo "<strong> None </strong>";
                        }
                    }else{
                        echo "<strong> None </strong>";
                    }
                }
            ?>
        <p>
            Last Accessed
        </p>
    </div>
    <div id="bkeeps">
        <div>
            <table>
                <?php
                    
                    $select = "SELECT * FROM `businessprofile` WHERE `BranchCode` = '$addID'";
                    $result = mysqli_query($conn, $select);

                    if($result){
                        while($row = mysqli_fetch_assoc($result)){
                            $code = $row["BranchCode"];


                            $add = $row["BranchAddress"];
                            $busid = $row
                            ?>
                                <tr>
                                    <td id="label">Branch Code:</td>
                                    <td><?= $code ?></td>
                                </tr>
                                <tr>
                                    <td id="label">Address:</td>
                                    <td><?= $add ?></td>
                                </tr>
                            <?php
                        }
                    }

                ?>
            </table>
                <ul>
                    <b>Bookkeepers</b>
                        <?php
                            $selbkeep = "SELECT * FROM `bkeeper` WHERE `ClientID` = '$clientid' AND `BusinessID` = '$busID' AND `brcode` = '$addID'";

                            $resbkeep = mysqli_query($conn, $selbkeep);

                            if($resbkeep){
                                if(mysqli_num_rows($resbkeep) > 0){
                                    while($row = mysqli_fetch_assoc($resbkeep)){
                                        ?>
                                            <li> <?= $row["Bkeepname"] ?> </li>
                                        <?php
                                    }
                                }else{
                                    ?>
                                        <li> No Bookkeeper(s) Assigned </li>
                                    <?php
                                }
                            }
                        ?>
                </ul>

                            <ul>
                                <b>Details</b>
                                <li>
                                    Accounting Periods
                                    <?php
                                        $seledit = "SELECT `book_date` FROM `books` WHERE `brcode` = '$addID' AND `bus_id` = '$busID' AND `client_id` = '$clientid'";
                                        $resedit = mysqli_query($conn, $seledit);
                        
                                        if($resedit){
                                            if(mysqli_num_rows($resedit) > 0){
                                                $row = mysqli_fetch_assoc($resedit);
                                                
                                                if($row["book_date"] !== NULL && $row["book_date"] !== ""){
                                                    ?>
                                                        <p><?= "- " . date("Y", strtotime($row["book_date"])); ?></p>
                                                    <?php
                                                }else{
                                                    ?>
                                                        <strong> None </strong>";
                                                    <?php
                                                }
                                            }else{
                                                ?>
                                                    <p>
                                                        <strong> No transactions yet </strong>
                                                    </p>
                                                <?php
                                            }
                                        }
                                    ?>
                                </li>
                            </ul>

                            <?php 
                        }
                    }
                ?>
        </div>
    </div>
    <div class="btn">
        <a href="?branch=<?= $_SESSION["busID"]?>" id="open">
            Open
        </a>
    </div>
</div>