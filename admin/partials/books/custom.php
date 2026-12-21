<?php
    include_once("../conn.php");

    clearstatcache();
?>

<form method="post">
    <select name="cat" id="cat">
        <?php
            if(isset($_POST["main_cat"])){

                $maincode = $_POST["main_cat"];

                $selcoa = "SELECT a.*, a.id AS `subid`, b.* FROM `sub_cat` a
                            INNER JOIN `acc_cat` b 
                            ON a.cat = b.id WHERE a.cat = '$maincode' ORDER BY b.id ASC";

                $rescoa = mysqli_query($conn, $selcoa);

                if($rescoa){
                    if(mysqli_num_rows($rescoa) > 0){
                        while($row = mysqli_fetch_assoc($rescoa)){
                            ?>
                                <option value="<?= $row["subid"] ?>"><?= $row["sub"] ?></option>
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