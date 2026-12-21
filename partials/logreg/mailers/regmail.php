<?php

    function regresp(){
        return "Verification Code has been sent to ";
    }

    function regsubj(){
        return "Sign-up Verification Code - Acsys";
    }

    function regtext($otp){
        return "Your verification code is: $otp";
    }

    function regmail($otp){
        return '<div class="email">
            <div class="top">
                Greetings from the Acsys Team!
            </div>
            <div class="body">
                <h3> 
                    
                </h3>

                <p id="message">
                    Thank you for choosing Acsys for your bookkeeping needs! 
                <br>
                    To complete your registration process, here is your verification code:
                </p>
                <p id="code">
                    <Strong> '. $otp .' </Strong>
                </p>
                <p id="note">
                    <strong> Note: </strong> If you did not request this, please contact our support team immediately.
                </p>
                <p id="team">
                    <span>Best Regards,</span>
                <br>
                    <span>Acsys Team</span>
                </p>
            </div>
            <div class="bottom">
                <p>For support, feel free to email us at <a href="mailto:Place your user mail here">Place your user mail here</a></p>
                <p>
                    © Acsys. | All Rights Reserved
                </p>
            </div>
        </div>';
    }

?>