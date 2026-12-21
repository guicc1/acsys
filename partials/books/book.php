<?php


    if(isset($_SESSION["clientid"])){
        $clientid = $_SESSION["clientid"];
    }

    if(isset($_POST["main_code"])){

        $maincode = $_POST["main_code"];
    }

    if(isset($_SESSION["menu"])){
        if($_SESSION["menu"] === "gen"){
            ?>
                <script>
                    $(function(){
                        $("div.books-menu div.menu div ul a#gen").click();
                    });
                </script>
            <?php
        }else{
            ?>
                <script>
                    $(function(){
                        $("div.books-menu div.menu div ul a#sales").click();
                    });
                </script>
            <?php
        }
    }
?>

<div class="book-flex">
    <!-- <div class="trans">
        <p> Input Transaction </p>

        <form method="post" class="sales">
            <p>
                <input type="date" name="date" id="date">
            </p>

            <p>
                <input type="text" name="cust" id="cust" placeholder="Customer Name">
            </p>

            <p>
                <input type="text" name="tname" id="tname" placeholder="e.g. AR_Juan" readonly>
            </p>

            <p>
                <input type="text" name="add" id="add" placeholder="Address of Customer">
            </p>

            <p>
                <input type="text" name="ref" id="ref" placeholder="Reference Number">
            </p>

            <p>
                <input type="text" name="tax" id="tax" placeholder="Tax ID No." title="9999-9999-9999" maxlength="14">
            </p>

            <p>
                <label for="output"> Account Receivable </label>
                <input type="text" class="numbers" name="receive" id="receive" placeholder="e.g. 10,000.00" value="0.00">
            </p>
            <p>
                <label for="output"> Cash On Sales </label>
                <input type="text" class="numbers" name="sales" id="sales" placeholder="e.g. 10,000.00" value="0.00">
            </p>
            <p>
                <label for="output"> Output Tax </label>
                <input type="text" class="numbers" name="output" id="output" placeholder="e.g. 10,000.00" value="0.00">
            </p>
            <p>
                <span class="sales action" id="add"> Add </span>
            </p>
        </form>
    </div> -->
    <div class="books-table">
        
    </div>

    <div class="panel">
        <div class="controls date">
            <p>Date</p>
            <span>
                <form method="post" id="date">
                    <input type="date" name="date" id="date">
                </form>
            </span>
        </div>
        <div class="controls coa">
            <p>Accounts</p>
            <span>
                <form method="post">
                    <select name="coa" id="coa">
                        <?php
                            $selcoa = "SELECT * FROM `main_coa` WHERE `client_id` = '$clientid' ORDER BY `acc_code` ASC";
                            $rescoa = mysqli_query($conn, $selcoa);

                            if($rescoa){
                                if(mysqli_num_rows($rescoa) > 0){
                                    while($row = mysqli_fetch_assoc($rescoa)){
                                        ?>
                                            <option data-cat="<?= $row["cat"]?>" value="<?= $row["acc_code"] ?>"><?= $row["acc_name"] ?></option>
                                        <?php
                                    }
                                }else{
                                    ?>
                                        <option value="0"> No Accounts Yet for this client </option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                    <input type="hidden" name="main_code">
                </form>
            </span>
        </div>
        <div class="controls subcoa">
            <p>Subsidiary</p>
            <span>
                
            </span>
        </div>
        <div class="controls cat">
            <p>Custom</p>
            <span>
                
            </span>
        </div>
        <div class="controls transac">
            <p> </p>
            <span>
                <form method="post" id="inputform">
                    <input type="text" name="trans" id="trans" placeholder="e.g. Transaction Name">
                </form>
            </span>
        </div>
        <div class="controls input">
            <p>Input</p>
            <span>
                <form method="post" id="inputform">
                    <input type="text" name="input" id="input" placeholder="0.00">
                </form>
            </span>
        </div>
        <div class="controls part">
            <span>
                <img src="/admin/assets/particulars.png">
            </span>
            <form method="post">
                <textarea name="pr" id="pr"></textarea>
            </form>
            <p>Particular</p>
        </div>
        <div class="controls toggle">
            <span>
                <p>Debit</p>
                <p>Credit</p>
            </span>
            <span>
                <div class="toggle">
                    <div class="tog-btn">
                        Dr
                    </div>
                </div>
            </span>
        </div>
        <div class="controls add">
            <span>
                <img src="/admin/assets/add.png">
            </span>
            <p>Add</p>
        </div>
        <div class="controls clr">
            <span>
                <img src="/admin/assets/clear.png">
            </span>
            <p>Clear</p>
        </div>
        <div class="controls rem">
            <span>
                <img src="/admin/assets/remove.png">
            </span>
            <p>Remove</p>
        </div>
    </div>
</div>


<div class="books-menu">
    <div class="menu">
        <div class="journals">
            <p> Journal </p>
            <ul>
                <a href="#"  id="gen">
                    <li>
                        <span class="arrow">

                        </span>
                        
                        <p>
                            General Journal
                        </p>

                        <span class="gen btn">

                        </span>
                    </li>
                </a>
                <a href="#" id="sales">
                    <li>
                        <span class="arrow">

                        </span>

                        <p>
                            Sales Book
                        </p>
                        
                        <span class="sales btn">

                        </span>
                    </li>
                </a>
                <a href="#" id="receipt">
                    <li>
                        <span class="arrow">

                        </span>

                        <p>
                            Cash Receipt
                        </p>

                        <span class="receipt btn">

                        </span>
                    </li>
                </a>
                <a href="#" id="purchase">
                    <li>
                        <span class="arrow">

                        </span>
                        <p>
                            Purchase Book
                        </p>
                        <span class="purchase btn">

                        </span>
                    </li>
                </a>
                <a href="#" id="disb">
                    <li>
                        <span class="arrow">

                        </span>
                        <p>
                            Cash Disburse
                        </p>
                        <span class="disb btn">
                        </span>
                    </li>
                </a>
            </ul>
        </div>
    </div>
</div>
