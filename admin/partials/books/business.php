<!--  All-->

<?php
    include_once("../partials/conn.php");

    clearstatcache();
?>

<div class="buss-cont">
</div>

<div class="cli-tab">
    <div>
        <table>
            <thead>
                <tr>
                    <th>
                        Client ID
                    </th>
                    <th>
                        Client Name
                    </th>
                </tr>
            </thead>

            <tbody>
                    <?php
                    $select = "SELECT * FROM `accounts` WHERE `user_role` = '2' AND `status` != '4'";

                    $result = mysqli_query($conn, $select);

                        if($result){
                            if(mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_assoc($result)){

                                    $middle = !empty($row["Middlename"]) ? substr($row["Middlename"], 0, 1) . "." : "";

                                    $name = $row["Lastname"] . ", " . $row["Firstname"] . " " . $middle;

                                    ?>
                                        <tr id="<?php echo $row["ClientID"];?>">
                                            <td><?php echo $row["ClientID"];?></td>
                                            <td><?php echo $name;?></td>
                                        </tr>
                                    <?php
                                }
                            }else{
                                
                                ?>
                                    <tr>
                                        <td colspan="2"> No Clients Available</td>
                                    </tr>
                                <?php
                            }
                        }
                    ?>
            </tbody>
        </table>
    </div>
</div>

<div class="bus-info">
    <p id="remind">
        Select a branch in the business list on left panel
    </p>
    
</div>