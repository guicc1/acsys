<?php
session_start();
include("../conn.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Acsys - Login
    </title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <?php
        include("../loghead.php");
    ?>

</head>
<body>
<div class="cont">
    <div class="tabs left">
        <div class="switch">

        </div>
        <ul>
            <li><a href="#login" id="login" class="active">LOGIN</a></li>
            <li><a href="#signup" id="signup">SIGN UP</a></li>
        </ul>
    </div>
    <div class="tabs right">

        <div class="logos"></div>

        <div class="form-box login">
            <form action="c_login.php" method="post">
                <div class="input-box">
                    <i class='bx bxs-user' style='color:#6DA06C'></i>
                    <input type="text" name="user_login_email" placeholder="Email" required>
                </div>

                <div class="input-box">
                    <i class='bx bxs-lock' style='color:#6DA06C'></i>
                    <input type="password" name="user_login_password" class="password" placeholder="Password" required>
                    <i class='bx bx-show eye-icon' style="cursor: pointer;"></i>
                </div>

                <div class="action-row">
                    <div class="forgot-link">
                        <a href="forgot.php">Forgot Password?</a>
                    </div>
                    
                    <button id="ClientLogAuth" class="btn">Login</button>
                </div>

                <p>
                    <a id="log-link" href="#register">Don't have an account?</a>
                </p>
            </form>
        </div>
    
        <div class="form reg">
            <form method="post">
                <p>
                    <input type="text" name="last" class="names" id="last" placeholder="Last Name">
                </p>
                <p>
                    <input type="text" name="first" class="names" id="first" placeholder="First Name">
                </p>
                <p>
                    <input type="text" name="middle" class="names" id="middle" placeholder="Middle Name">
                    <select name="suffix" class="suffix" id="suffix">
                        <option value="">N/A</option>
                        <option value="Jr.">Jr.</option>
                        <option value="Sr.">Sr.</option>
                    </select>
                </p>
                <p>
                    <input type="email" name="email" class="email" id="email" placeholder="Email Address">
                    <button id="verif" class="send">Send Code</button>
                </p>
                <p>
                    <input type="password" name="pass" id="pass" placeholder="Password">
                    <span id="see-pass"></span>
                </p>
                <p>
                    <input type="password" name="cpass" id="cpass" placeholder="Confirm Password">
                    <span id="see-cpass"></span>
                </p>
                <p>
                    <input type="submit" name="reg" id="reg" value="Register">
                </p>
                <p>
                    <a id="reg-link" href="#signin">Already have an account?</a>
                </p>
            </form>
        </div>
    </div>

    <div class="client-modal-cont">
            <div class="regmodal" id="ClientLoginVerification">
                <div class="head">
                    <p> Email Verification </p>
                </div>

                <div class="icon">
                    <img src="/assets/Authentication-logo.png">
                </div>

                <div class="modal-form">
                    <input type="hidden" id="user_role" name="user_role" value="">
                    <p id="title">
                        2-Step Authentication
                    </p>

                    <p id="remind">
                        <span>Enter the 6-digit code we sent to </span>

                        <b>
                            <p id="log_email" name="log_email">Your Email</p>
                        </b>
                    </p>
                    <form action="#">
                        <input type="number" name="client_otp_code" id="clientlogvercode" placeholder="Enter 6-digit code" max="999999" oninput="limitDigits(this)"> <br/>

                        <a href="#" id="client_resend_code">Send a new code</a> <br/>

                        <button type="button" id="ClientLoginVerifyBtn" class="verify-btn btn">Verify</button>
                    </form>
                </div>
            </div>
        </div>

    <div class="reg-modal">
        <div class="mod-cont">
            <span id="mod-head">
                Profile Registration
                <span style="font-weigth: normal">
                    (Continue setup or skip)
                </span>
            </span>
            <form method="post" id="reg-modal-form">
                <div class="mod-left">
                    <span class="left-head">
                        USER PROFILE
                    </span>
                    <span class="subhead">
                        <span> Client ID: </span>
                        <span>ABCDEF</span>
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
    </div>
</body>
</html>

