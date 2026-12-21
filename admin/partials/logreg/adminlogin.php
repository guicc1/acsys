    <?php 
    session_start();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!--BOXICONS-->
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
        <title>
            Acsys - Admin Login
        </title>
        <?php
            include("../logheader.php");
        ?>
    </head>
    <body>
        <div class="cont">
            <div class="tabs left">
                <div class="switch">

                </div>
                <ul>
                    <li><a href="#login" id="login" class="active">LOGIN</a></li>
                </ul>
            </div>
            <div class="tabs right">

            <div class="logos"></div>
                <!--  -->
                <!-- LOGIN FORM -->
    <div class="form-box login">
        
        <form action="login.php" method="post">
            <div class="input-box">
                <i class='bx bxs-user' style='color:#94da94'></i>
                <input type="text" name="login_email" placeholder="AdminID/Email" required>
            </div>

            <div class="input-box">
                <i class='bx bxs-lock' style='color:#94da94'></i>
                <input type="password" name="login_password" class="password" placeholder="Password" required>
                <i class='bx bx-show eye-icon' style="cursor: pointer;"></i>
            </div>

            <div class="action-row">
            <div class="forgot-link">
                <a href="forgot.php">Forgot Password?</a>
            </div>

            <input type="submit" id="LogAuth" value="Login" class="btn">
</div>
        </form>
    </div>


        <div class="modal-cont">

                <div class="modal" id="LoginVerification">

                    <div class="head">
                        <p> Email Verification </p>
                    </div>

                    <div class="icon">
                        <img src="../../assets/bkeep-fill.png">
                    </div>

                    <div class="modal-form">
                        <p id="title">
                            2-Step Authentication
                        </p>

                        <p id="remind">
                        <span>Enter the 6-digit code we sent to </span>
                        

                        <b>
                               <p id="log_email" name="log_email"> Your Email </p>
                        </b>
                        </p>

                <form action="#">
                    <input type="text" name="otp_code" id="logvercode" placeholder="Enter 6-digit code" max="999999" oninput="limitDigi(this)"> <br/>
                    <a href="#" id="resendCode">Send a new code</a>
                    <button type="button" id="LoginVerifyBtn" class="verify-btn btn">Verify now</button>
                </form>
                        
                    </div>
                </div>
            </div>
        
        </div> 
    
        <!-- echo isset($_SESSION['otp_email']) ? $_SESSION['otp_email'] : 'your email';-->
    </body>


    </html>

