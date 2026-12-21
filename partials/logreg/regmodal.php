<?php
    include("../conn.php");

    if(isset($_SESSION["info"])){
        echo $email = $_SESSION["info"]["email"];
        echo $name = $_SESSION["info"]["name"];
        echo $cid = $_SESSION["info"]["cid"];
    }
?>

<div class="mod-cont">
            <span id="mod-head">
                Profile Registration 
                <span style="font-weigth: normal">
                    (Continue setup or skip)
                </span>
            </span>
            <form method="post" id="reg-modal-form" enctype="multipart/form-data">
                <div class="mod-left">
                    <span class="left-head">
                        USER PROFILE
                    </span>
                    <span class="subhead">
                        <span> Client ID: </span>
                        <span> ABCDEF </span>
                    </span>

                    <div class="user">
                        <div class="pic">
                            <input type="file" name="pic" id="pic">
                            <label for="pic">
                                <span id="cover">
                                    Upload
                                </span>
                            </label>
                        </div>

                        <div class="form">
                            <p>
                                <span>
                                    Name:
                                </span>
                                
                                Juan Dela Cruz
                            </p>
                            <p>
                                <label for="tin">
                                    TIN:
                                </label>

                                <input type="text" name="tin" id="tin" placeholder="e.g. 123-456-789-00000" maxlength="20">
                            </p>
                            <p>
                                <span>
                                    Contact Details
                                </span>
                            </p>
                            <p>
                                <label for="mobile">
                                    Mobile No:
                                </label>
                                <input type="text" name="mobile" id="mobile" placeholder="e.g. 09123456789">
                            </p>
                            <p>
                                <span>
                                    Email:
                                </span>
                                
                                example@gmail.com
                            </p>
                        </div>
                    </div>
                </div>
                <span id="line"></span>
                <div class="mod-right">
                    <span class="right-head">
                        BUSINESS PROFILE
                    </span>
                    <span id="divider">
                    </span>
                    <div class="bus-form">
                        <p>
                            <label for="bus-name">
                                Company Name: 
                            </label>

                            <input type="text" name="bus-name" id="bus-name" placeholder="e.g. Juan Trading">
                        </p>
                        <p>
                            <label for="bus-add">
                                Business Address: 
                            </label>
                            <input type="text" name="bus-add" id="bus-add" placeholder="e.g. Baranggay, City">
                        </p>
                        <p>
                            <label for="br-code">
                                Branch Code: 
                            </label>
                            <input type="text" name="br-code" id="br-code" placeholder="e.g. MAIN">
                        </p>
                        <p>
                            <label for="bus-cat">
                                Category: 
                            </label>
                            <select name="bus-cat" id="bus-cat">
                                <?php
                                    $select = "SELECT * FROM `bus-cat`";
                                    $result = mysqli_query($conn, $select);

                                    if($result){
                                        while($row = mysqli_fetch_assoc($result)){
                                            ?>
                                                <option value="<?= $row["id"] ?>">
                                                    <?= $row["cat"] ?>
                                                </option>
                                            <?php
                                        }
                                    }
                                ?>
                            </select>
                        </p>
                        <p>
                            <label for="br-tin">
                                Business TIN: 
                            </label>
                            <input type="text" name="br-tin" id="br-tin" maxlength="20" placeholder="e.g. 123-456-789-00001">
                        </p>
                    </div>
                </div>
            </form>
            <div class="btns">
                <span>
                    <button id="done">Done</button>
                </span>

                <span>
                    <button id="skip">Skip</button>
                </span>
            </div>
        </div>