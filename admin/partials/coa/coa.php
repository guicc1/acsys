<div class="coa">
    <div class="cont left">
        <div class="gen-input">
            <form method="post">
                <span>
                    <p>
                        Category:
                    </p>
                    <p>
                        <select name="cat" id="cat">
                            <?php

                            unset($_SESSION["client"]);

                            $select = "SELECT * FROM `acc_cat` ORDER BY `id`";
                            $result = mysqli_query($conn, $select);

                            if($result){
                                if(mysqli_num_rows($result) > 0){
                                    while($row = mysqli_fetch_assoc($result)){
                                    ?>
                                        <option value="<?php echo $row["id"];?>">
                                            <?php echo $row["cat"];?>
                                        </option>
                                    <?php
                                    }
                                }else{
                                ?>
                                    <option value="0">
                                        No Categories Available
                                    </option>
                                <?php
                                }
                            }else{
                            ?>
                                <option value="0">
                                    Connection Error
                                </option>
                            <?php
                            }
                            ?>
                        </select>
                    </p>
                </span>
                <span>
                    <p>
                        Code:
                    </p>
                    <p>
                        <input name="gen-code" id="gen-code" type="text" placeholder="e.g. 100" maxlength="3">
                    </p>
                </span>
                <span>
                    <p>
                        Account:
                    </p>
                    <p>
                        <input name="gen-name" id="gen-name" type="text" placeholder="e.g. Cash">
                    </p>
                </span>
                <!-- <span>
                    <p>
                        Debit:
                    </p>

                    <p>
                        <input name="dr-bal" id="dr-bal" class="beg-bal" type="text" placeholder="e.g. 10,000.00" value="0.00">
                    </p>
                </span> 
                <span>
                    <p>
                        Credit:
                    </p>

                    <p>
                        <input name="cr-bal" id="cr-bal" class="beg-bal" type="text" placeholder="e.g. 10,000.00" value="0.00">
                    </p>
                </span> -->
                <span id="btn">
                    <p>
                        <input type="submit" name="gen" value="Add">
                    </p>
                    <p>
                        <input type="submit" name="upd" value="Update">
                    </p>
                    <p>
                        <input type="submit" name="del" value="Delete">
                    </p>
                </span>
            </form>
        </div>
        <div class="clients">
            <!-- table nasa js -->
        </div>
    </div>

    <div class="cont right">
        <div style="display: grid; grid-template-rows: 1fr auto;">
            <div class="gen-table">
            </div>
            <div class="gen-tot">
                <table class="gen-tot">
                    <tbody>
                        <tr>
                            <td>Total</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td id="gen-dr">0.00</td>
                            <td id="gen-cr">0.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="sub-table">
        </div>  
    </div>
</div>