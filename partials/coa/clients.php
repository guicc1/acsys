<!--  -->

<?php
    include_once("../conn.php");

    clearstatcache();
?>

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
                // lalagyan ng status na except for disabled or 4 (status = 4)

                $select = "SELECT * FROM `accounts` WHERE `user_role` = '2'";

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
                        }
                    }
                ?>
        </tbody>
    </table>
</div>