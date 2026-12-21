<style>
    div.trans{
        display: none;
    }

    div.table{
        grid-template-rows: auto 1fr auto;
    }

    div.panel{
        display: none;
    }

    div.book-cont{
        border-bottom: 1px solid rgb(31, 31, 31, .25);
        border-radius: 5px;
    }

    div.books-menu{
        display: none;
    }

    div.tables{
        display: grid;
        grid-template-columns: repeat(2, auto);
        gap: 1rem;
    }

    div.content-cont{
        height: unset;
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

    $clientid = $_SESSION["ClientID"];
    $busid = $_SESSION["branch"];
    $brcode = $_SESSION["brCode"];
?>

<div class="table">
    <table class="header">
        <tr>
            <td> 
                <p> General & Subsidiary Ledgers </p>
                <p> For the month of <span id="month"></span> 2025 </p>
            </td>
        </tr>
    </table>

    <div class="tables">
        <?php 
        
            $select = "SELECT * FROM `main_coa` WHERE `client_id` = '$clientid' 
                        ORDER BY acc_code ASC";
            
            $result = mysqli_query($conn, $select);
        
            if($result){
                if(mysqli_num_rows($result) > 0){

                while($row = mysqli_fetch_assoc($result)){

                    $acccode = $row["acc_code"];
                    ?>
                        <div class="ledgers">
                            <div class="title sales">
                                <p>
                                    Account Name: <strong> <?= $row["acc_name"] ?> </strong>
                                </p>
                                <p>
                                    Account Code: <strong> <?= $row["acc_code"] ?> </strong>
                                </p>
                            </div>

                            <div class="book-cont">
                                <div>
                                    <table class="main-tab">
                                        <thead>
                                            <tr>
                                                <th>Account Code</th>
                                                <th>Particulars</th>
                                                <th>Debit</th>
                                                <th>Credit</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php

                                                $select1 = "SELECT * FROM `sub_coa` WHERE `acc_code` = '$acccode' AND `client_id` = '$clientid' AND `busid` = '$busid' AND `brcode` = '$brcode' ORDER BY `acc_code` DESC, `sub_code` ASC";

                                                $result1 = mysqli_query($conn, $select1);

                                                $total_debit = 0;
                                                $total_credit = 0;

                                                if($result1){
                                                    if(mysqli_num_rows($result1) > 0){
                                                        while($row1 = mysqli_fetch_assoc($result1)){
                                                            ?>
                                                            <tr data-id="<?= $row1["id"] ?>">
                                                                <td> 
                                                                    <?=
                                                                        $row1["sub_code"];
                                                                    ?> 
                                                                </td>
                                                                <td> 
                                                                    <?= $row1["sub_name"] ?>
                                                                </td>
                                                                <td> 
                                                                    <?= number_format($row1["dr_bal"], 2); 
                                                                    $total_debit += floatval($row["dr_bal"]);
                                                                    ?>
                                                                </td>
                                                                <td> 
                                                                    <?= number_format($row1["cr_bal"], 2);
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
                        </div>
                    <?php
                }
                }
            }
        ?>
    </div>

    <div class="views">
        <label for="ledger">
            <input type="checkbox" name="ledger" id="ledger" checked>
            Ledger View
        </label>

        <label for="group">
            <input type="checkbox" name="group" id="group">
            Group Labels
        </label>
    </div>
</div>