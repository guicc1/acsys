<?php
    include_once("../conn.php");

    clearstatcache();
    unset($_SESSION["maincoa"]);
?>

<div>
    <table>
        <thead>
            <tr>
                <th>
                    Business ID
                </th>
                <th>
                    Branch Code
                </th>
                <th>
                    Code
                </th>
                <th>
                    Subsidiary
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
                <th>
                    Action
                </th>
            </tr>
        </thead>

        <tbody>
            <?php
            
            ?>
            <tr>
                <?php

                    if(isset($_POST["maincoa"]) && isset($_POST["client"])){

                        $_SESSION["maincoa"] = $_POST["maincoa"];
                        $_SESSION["client"] = $_POST["client"];

                    }else if(isset($_POST["client"])){
                        $_SESSION["client"] = $_POST["client"];
                    }

                    if(isset($_SESSION["maincoa"]) && isset($_SESSION["client"])){

                        if(!empty($_SESSION["maincoa"]) && !empty($_SESSION["client"])){
                            $maincoa = $_SESSION["maincoa"];
                            $client = $_SESSION["client"];  
        
                            $select = "SELECT a.*, a.id AS `sub_id`, c.*, 
                                    CONCAT(`acc_code`, '-', `sub_code`) AS `code`,
                                    SUM(a.dr_bal) OVER(PARTITION BY a.client_id) AS `dr_tot`,  
                                    SUM(a.cr_bal) OVER(PARTITION BY a.client_id) AS `cr_tot`
                                    FROM `sub_coa` a
                                    INNER JOIN sub_cat c ON a.sub_cat = c.id
                                    WHERE a.client_id = '$client' AND acc_code = '$maincoa'
                                    ORDER BY `acc_code` ASC, `sub_code` ASC";
        
                            $result = mysqli_query($conn, $select);

                            $drtot = 0;
                            $crtot = 0;
        
                            if($result){
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                        ?>
                                            <tr id="<?php echo $row["sub_id"]?>">
                                                <td><?php echo $row["busid"];?></td>
                                                <td><?php echo $row["brcode"];?></td>
                                                <td><?php echo $row["code"];?></td>
                                                <td><?php echo $row["sub_name"];?></td>
                                                <td><?php echo $row["sub"];?></td>
                                                <td><?php echo number_format($row["dr_bal"], 2);?></td>
                                                <td><?php echo number_format($row["cr_bal"], 2);?></td>
                                                <td>
                                                    <span class="del-sub" data-id="<?php echo $row["sub_id"]?>"><img src="/admin/assets/delete.png"></span>
                                                </td>
                                            </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                        <tr id="0">
                                            <td colspan = "8"> No categories yet </td>
                                        </tr>
                                    <?php
                                }
                            }
                        }
                    }else if(isset($_SESSION["client"])){

                            $client = $_SESSION["client"];

                            $select = "SELECT a.*, a.id AS `sub_id`, c.*, 
                                    CONCAT(`acc_code`, '-', `sub_code`) AS `code`,
                                    SUM(a.dr_bal) OVER(PARTITION BY a.client_id) AS `dr_tot`,  
                                    SUM(a.cr_bal) OVER(PARTITION BY a.client_id) AS `cr_tot`
                                    FROM `sub_coa` a
                                    INNER JOIN sub_cat c ON a.sub_cat = c.id 
                                    WHERE a.client_id = '$client'
                                    ORDER BY `acc_code` ASC, `sub_code` ASC";
        
                            $result = mysqli_query($conn, $select);
        
                            if($result){
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                        ?>
                                            <tr id="<?php echo $row["sub_id"]?>">
                                                <td><?php echo $row["busid"];?></td>
                                                <td><?php echo $row["brcode"];?></td>
                                                <td><?php echo $row["code"];?></td>
                                                <td><?php echo $row["sub_name"];?></td>
                                                <td><?php echo $row["sub"];?></td>
                                                <td><?php echo number_format($row["dr_bal"], 2);?></td>
                                                <td><?php echo number_format($row["cr_bal"], 2);?></td>
                                                <td>
                                                    <span class="del-sub" data-id="<?php echo $row["sub_id"]?>"><img src="/admin/assets/delete.png"></span>
                                                </td>
                                            </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                        <tr id="0">
                                            <td colspan = "8"> No subsidiaries yet </td>
                                        </tr>
                                    <?php
                                }
                            }
                    }else{
                        ?>
                            <tr id="0">
                                <td colspan = "8"> Select a client first </td>
                            </tr>
                        <?php
                    }
                ?>
            </tr>
        </tbody>
    </table>
</div>