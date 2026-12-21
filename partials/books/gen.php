<style>
    div.trans{
        display: none;
    }
</style>

<?php

    include_once("../conn.php");

    clearstatcache();

    if(isset($_POST["branch"])){
        if(!empty($_POST["branch"])){
            $busID = $_POST["branch"];
            
            $select = "SELECT a.*, b.Firstname AS `first`
                        FROM `businessprofile` a 
                        INNER JOIN `accounts` b ON a.ClientID = b.ClientID
                        WHERE `BusinessID` = '$busID'";

            $result = mysqli_query($conn, $select);

            if($result){
                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){
                        $_SESSION["first"] = $row["first"];
                        $_SESSION["busName"] = $row["BusinessName"];
                    }
                }
            }
        }
    }

    if(isset($_POST["menu"])){
        if(!empty($_POST["menu"])){
            $_SESSION["menu"] = json_decode($_POST["menu"], true);
        }
    }
?>

<div class="table">
    <table class="header">
        <tr>
            <td rowspan="2"> <?=$_SESSION["busName"]?></td>
            <td> 
                <p> General Journal </p>
                <p> For the month of <span id="month"></span> 2025 </p>
            </td>
        </tr>
    </table>

    <div class="book-cont">
        <div>
            <table class="main-tab">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Account Code</th>
                        <th>Particulars</th>
                        <th>Debit</th>
                        <th>Credit</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $clientid = $_SESSION["ClientID"];
                        $busid = $_SESSION["branch"];
                        $brcode = $_SESSION["brCode"];

                        $select = "SELECT * FROM `books` WHERE `client_id` = '$clientid' AND `bus_id` = '$busid' AND `brcode` = '$brcode' ORDER BY `book_date` ASC, `gl_id` ASC, `sl_id` ASC";

                        $result = mysqli_query($conn, $select);

                        $total_debit = 0;
                        $total_credit = 0;

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    ?>
                                    <tr data-id="<?= $row["id"] ?>">
                                        <td> 
                                            <?= date("d", strtotime($row["book_date"])); ?> 
                                        </td>
                                        <td> 
                                            <?php
                                                if (isset($row["coa_id"]) && $row["coa_id"] == 0) { 
                                                    echo $row["gl_id"];
                                                } else if (isset($row["coa_id"]) && !empty($row["coa_id"])) { 
                                                    echo $row["gl_id"] . " - " . $row["coa_id"];
                                                } else {
                                                    echo $row["gl_id"];
                                                }
                                            ?> 
                                        </td>
                                        <td> 
                                            <?= $row["part"] ?>
                                        </td>
                                        <td> 
                                            <?= number_format($row["dr_bal"], 2); 
                                            $total_debit += floatval($row["dr_bal"]);
                                            ?>
                                        </td>
                                        <td> 
                                            <?= number_format($row["cr_bal"], 2);
                                            $total_credit += floatval($row["cr_bal"]);
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                    <tr>
                                       <td colspan="5">
                                            No transactions yet
                                       </td>
                                    </tr>
                                <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="foot-cont">
        <table class="tab-foot">
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td id="tot-dr">
                    <?= number_format($total_debit, 2); ?>
                </td>
                <td id="tot-cr">
                    <?= number_format($total_credit, 2); ?>
                </td>
            </tr>
        </table>
    </div>

    <div class="views">
        <label for="ledger">
            <input type="checkbox" name="ledger" id="ledger">
            Ledger View
        </label>

        <label for="group">
            <input type="checkbox" name="group" id="group">
            Group Labels
        </label>
    </div>
</div>