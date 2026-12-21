
<style>
    div.panel{
        display: none;
    }

    div.book-flex{
        grid-template-rows: auto;
        grid-template-columns: auto 1fr;
    }

    div.books-table{
        grid-column: 2;
    }

    div.table div.foot-cont{
        border-radius: 0 0 30px 30px;
    }

    div.book-cont{
        border-bottom: 1px solid rgb(31, 31, 31, .2);
        border-radius: 5px;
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
                <p> Sales Journal </p>
                <p> For the month of <span id="month"></span> 2025 </p>
            </td>
        </tr>
    </table>

    <div class="book-cont">
        <div>
            <table class="main-tab">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Date</th>
                        <th>Customer Name</th>
                        <th>Transaction Name</th>
                        <th>Address</th>
                        <th>Ref. No.</th>
                        <th>Tax ID no.</th>
                        <th>Account Receivable</th>
                        <th>Sales</th>
                        <th>Output Tax</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        $clientid = $_SESSION["ClientID"];
                        $busid = $_SESSION["branch"];
                        $brcode = $_SESSION["brCode"];

                        $select = "SELECT * FROM `sales` WHERE `client_id` = '$clientid' AND `bus_id` = '$busid' AND `brcode` = '$brcode' ORDER BY `date` ASC";

                        $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){
                                    ?>
                                    <tr data-id="<?= $row["id"] ?>">
                                        <td>
                                            <span class="del-sal"><img 
                                            data-id="<?php echo $row["id"]?>" src="/admin/assets/delete.png"></span>
                                        </td>
                                        <td> 
                                            <?= date("m/d/Y", strtotime($row["date"])); ?> 
                                        </td>
                                        <td> 
                                            <?= $row["cust"]; ?> 
                                        </td>
                                        <td> 
                                            <?= $row["trans"]; ?>
                                        </td>
                                        <td> 
                                            <?= $row["addr"]; ?>
                                        </td>
                                        <td> 
                                            <?= $row["ref"]; ?>
                                        </td>
                                        <td> 
                                            <?= $row["taxid"]; ?>
                                        </td>
                                        <td> 
                                            <?= number_format($row["receive"], 2); ?>
                                        </td>
                                        <td> 
                                            <?= number_format($row["sales"], 2); ?>
                                        </td>
                                        <td> 
                                            <?= number_format($row["output"], 2); ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }else{
                                ?>
                                    <tr>
                                    <td colspan="10">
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
