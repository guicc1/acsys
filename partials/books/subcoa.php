<?php
    include_once("../conn.php");

    clearstatcache();
?>

<form method="post">
    <select name="subcoa" id="subcoa">
        <?php
            if(isset($_POST["main_code"]) && isset($_SESSION["clientid"])){

                $maincode = $_POST["main_code"];
                $clientid = $_SESSION["clientid"];


                $selcoa = "SELECT * FROM `sub_coa` WHERE `client_id` = '$clientid' AND `acc_code` = '$maincode'";
                $rescoa = mysqli_query($conn, $selcoa);

                if($rescoa){
                    if(mysqli_num_rows($rescoa) > 0){
                        while($row = mysqli_fetch_assoc($rescoa)){
                            ?>
                                <option value="<?= $row["sub_code"] ?>"><?= $row["sub_name"] ?></option>
                            <?php
                        }
                    }else{
                        ?>
                            <option value="0"> ------- </option>
                        <?php
                    }
                }
            }else{
                ?>
                    <option value="0"> </option>
                <?php
            }
        ?>
    </select>
</form>