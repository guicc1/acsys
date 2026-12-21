<!--  -->
<?php
    include("../conn.php");

    clearstatcache();

    if(isset($_POST["row"])){
        $data = json_decode($_POST["row"], true);

        if(!empty($data)){

            $id = $data;

            $select = "SELECT * FROM `books` WHERE `id` = '$id'";

            $result = mysqli_query($conn, $select);

            if($result){
                $row = mysqli_fetch_assoc($result);

                $clientid = $row["client_id"];
                $busid = $row["bus_id"];
                $brcode = $row["brcode"];

                $sub = $row["coa_id"];
                $main = $row["gl_id"];

                $dr = $row["dr_bal"];
                $cr = $row["cr_bal"];

                $update = "UPDATE `sub_coa` 
                            SET
                            `dr_bal` = `dr_bal` - $dr,
                            `cr_bal` = `cr_bal` - $cr
                            WHERE `sub_code` = '$sub' AND `acc_code` = '$main' AND `client_id` = '$clientid' AND `busid` = '$busid' AND `brcode` = '$brcode'";

                mysqli_query($conn, $update);

                $update1 = "UPDATE `main_coa` 
                            SET
                            `dr_bal` = `dr_bal` - $dr,
                            `cr_bal` = `cr_bal` - $cr
                            WHERE `acc_code` = '$main' AND `client_id` = '$clientid'";

                mysqli_query($conn, $update1);

                $delete = "DELETE FROM `books` WHERE `id` = '$id'";

                $result = mysqli_query($conn, $delete);

                if($result){
                    echo "Record Deleted.";
                }else{
                    echo "There's an error on deleting the data";
                }

            }

            
        }
    }
?>