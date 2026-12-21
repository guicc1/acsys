<?php
    include_once("../conn.php");

    clearstatcache();
?>

<div>
    <table>
        <thead>
            <tr>
                <th>
                    Code
                </th>
                <th>
                    General Account
                </th>
                <th>
                    Category
                </th>
                <th>
                    Debit
                </th>
                <th>
                    Credit
                </th>
            </tr>
        </thead>

        <tbody>
            <?php

                if(isset($_SESSION["ClientID"])){
                    $_SESSION["client"] = $_SESSION["ClientID"];
                    unset($_SESSION["drtot"]);
                }

                if(isset($_SESSION["client"])){

                    $clientID = $_SESSION["client"];

                    $select = 
                    "SELECT a.*, a.id AS `ids`, c.*, 
                    SUM(a.dr_bal) OVER(PARTITION BY a.client_id) AS `dr_tot`,  
                    SUM(a.cr_bal) OVER(PARTITION BY a.client_id) AS `cr_tot`,
                    c.id AS `catid`
                    FROM `main_coa` a
                    INNER JOIN acc_cat c ON a.cat = c.id
                    WHERE a.client_id = '$clientID' ORDER BY `acc_code` ASC";

                    $result = mysqli_query($conn, $select);

                    $drtot = 0;
                    $crtot = 0;

                    if($result){
                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                                ?>
                                    <tr id="<?php echo $row["ids"]?>" data-code="<?php echo $row["acc_code"];?>">
                                        <td><?php echo $row["acc_code"];?></td>
                                        <td><?php echo $row["acc_name"];?></td>
                                        <td data-id="<?= $row["catid"] ?>"><?php echo $row["cat"];?></td>
                                        <td><?php echo number_format($row["dr_bal"], 2);?></td>
                                        <td><?php echo number_format($row["cr_bal"], 2);?></td>
                                    </tr>
                                <?php

                                $drtot += floatval($row["dr_bal"]);
                                $crtot += floatval($row["cr_bal"]);
                            }
                            
                            $_SESSION["drtot"] = number_format($drtot, 2);
                            $_SESSION["crtot"] = number_format($crtot, 2);
                        }else{
                            ?>
                                <tr id="0">
                                    <td colspan = "5"> No available accounts yet </td>
                                </tr>
                            <?php

                            $_SESSION["drtot"] = "0.00";
                            $_SESSION["crtot"] = "0.00";
                        }
                    }
                }else{
                    ?>
                        <tr id="0">
                            <td colspan = "5"> Select a client first </td>
                        </tr>
                    <?php

                    $_SESSION["drtot"] = "0.00";
                    $_SESSION["crtot"] = "0.00";
                }
            ?>
        </tbody>
    </table>
</div>