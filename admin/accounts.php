<?php
include("partials/accounts/accountsfunction.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        Admin - Accounts
    </title>
    <?php
        include("partials/header.php");
    ?>

    <link rel="stylesheet" href="resources/styles/accounts/accounts.css"/>
    <script src="resources/scripts/accounts/accounts.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<style>
    div.main-cont{
        display: grid;
        grid-template-rows: auto auto 1fr;
    }

    div.nav-cont.open {
        grid-row: 1 / 3;
    }
</style>

 <div class="main-cont">
 <?php
        include("partials/nav.php");
    ?>
    <div class="title-cont">
        <div class="page-title">
            <span id="title">
                Accounts
            </span>
            <span>
                
            </span>
        </div>
    </div>
<div class="content-cont">
    <div class="search-wrapper">
        <input type="text" placeholder="Search" class="search-input" id="search-input" name="search-input">
    </div>
    <a href="#" class="disabled-account-link" name="disabled-account">View Disabled Account</a>

    <div class="content">
        <div class="left-container">
            <div class="account-container">
                <h2>Accounts Information</h2>
                <form action="/admin/accounts.php" method="POST" id="AccountsForm">
                    
                            <div class="role-container">
                            <label for="role">Role:</label>

                            <select id="role" name="role">
                                <?php
                                    $select = "SELECT * FROM `userrole` WHERE `roleid` != 3";
                                    $query = mysqli_query($conn, $select);

                                    if($query){
                                        if(mysqli_num_rows($query) > 0){
                                            while($row = mysqli_fetch_assoc($query)){

                                                ?>
                                                <option value="<?php echo $row["roleid"]?>"><?php echo $row["user_role"]?></option>
                                                <?php
                                            }
                                        }
                                    }
                                ?>
                            </select>
                        </div>
                    <div class="input-box">
                    <input type="hidden" id="client-id" name="client-id">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="user-lastname"  placeholder="Lastname" >
                        <input type="text" id="name" name="user-middlename" placeholder="Middlename" >
                        <input type="text" id="name" name="user-firstname"  placeholder="Firstname">
                        <select id="suffix" name="suffix">
                                <option value="">Suffix</option>
                                <option value="Sr.">Sr.</option>
                                <option value="Jr.">Jr.</option>
                            </select>
                    </div>
                    <div class="input-box">
                    <label for="user-emails">Email:</label>
                        <input type="hidden" class="user-emails" id="hidden_user_emails" name="hidden-user-emails" placeholder="Email Address">
                        <input type="text" class="user-emails" name="user_emails"  id="user_emails" placeholder="Email Address" disabled>
                        <button type="button" class="changeaccbtn" name="changeaccbtn" >Change</button> 
                        <button type="button" class="accverifybtn" name="accverifybtn"  id="accverifybtn"style="display: none;">Verify</button>  
                    </div>
                    <div class="input-box">
                    <label for="user-pass">Password:</label>
                    <span id="passfield">
                        <input type="password" id="user-pass" name="user-pass" placeholder="********" >
                        <img src="/admin/assets/see.png" id="see">
                    </span>
                        <button type="button" class="generateaccbtn" name="generateaccbtn">Generate</button>   
                    </div>
                </div>
            </div>
            <div class="btnaction-container">
                    <div class="button-container">
                        <div class="left-buttons">
                            <button type="button" class="newacc" name="newacc" id="newacc">New</button>
                            <button type="button" class="editacc" name="edit" id="editacc">Edit</button>
                            <button type="submit" class="addaccbtn" name="addaccbtn" id="addaccbtn" style="display: none;">Save</button>
                            <button type="submit" class="editaccbtn" name="editaccbtn" id="editaccbtn" style="display: none;">Save</button>
                        </div>
                        <button type="submit" class="editaccbtn" name="editaccbtn" id="editaccbtn" style="display: none;">Save</button>
                        <button type="button" class="cancelaccbtn" name="cancelaccbtn" id="cancelaccbtn" style="display: none;">Cancel</button>
                        <button type="submit" class="disableacc" id="disableacc" name="disableacc">Disable</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="form-container">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Fullname</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="datafilteration">
                    <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                // Determine the text color based on status
                                $statusColor = ($row['status'] === 'Active') ? '#5a8f5a' : '#CC3A40';

                                echo "<tr class='clickable-row' 
                                        data-fullname='" . htmlspecialchars($row['Fullname']) . "' 
                                        data-email='" . htmlspecialchars($row['Email']) . "' 
                                        data-role='" . htmlspecialchars($row['roles']) . "' 
                                        data-roleid='" . htmlspecialchars($row['roleid']) . "' 
                                        data-status='" . htmlspecialchars($row['status']) . "' 
                                        data-ClientID='" . htmlspecialchars($row['ClientID']) . "' 
                                        data-suffix='" . htmlspecialchars($row['suffix']) . "'>
                                        <td>" . htmlspecialchars($row['Fullname']) . "</td>
                                        <td>" . htmlspecialchars($row['Email']) . "</td>
                                        <td>" . htmlspecialchars($row['roles']) . "</td>
                                        <td style='color: {$statusColor}; font-weight: bold;'>" . htmlspecialchars($row['status']) . "</td>
                                    </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No records found</td></tr>";
                        }
                        ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
   
            <div class="disable-modal-overlay" id="disabledAccountModal">
                <div class="disable-modal">
                    <div class="disable-modal-header">
                        <span>Accounts</span>
                        <button onclick="closeModal()">&times;</button>
                    </div>
                    <div class="disable-modal-content">
                    <div class="search-filter-container">
                    <select id="roleFilter" name="roleFilter">
                        <option value="">All Roles</option>
                        <option value="Client">Client</option>
                        <option value="Admin">Admin</option>
                    </select>
                    <input type="text" id="disabled-search-input" name="disabled-search-input" placeholder="Search by name or email">
        
                </div>
                <div class="table-wrapper">
                <div class="disabled-table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </thead>
                                <tbody id="disableddatafilteration">
                                <?php
                                    if ($result_disabled && $result_disabled->num_rows > 0) {
                                        while ($row = $result_disabled->fetch_assoc()) {
                                            echo "<tr class='clickable-rows' data-email='" . htmlspecialchars($row['Email']) . "'>
                                                    <td>" . htmlspecialchars($row['Fullname']) . "</td>
                                                    <td>" . htmlspecialchars($row['Email']) . "</td>
                                                    <td>" . htmlspecialchars($row['roles']) . "</td>
                                                </tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='3'>No disabled users found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="disable-modal-footer">
                        <button type="submit" class="footerbtn accbtn-delete" name="accbtn-delete" id="accbtn-delete">Delete</button>
                        <button type="submit" class="footerbtn accbtn-enable" name="accbtn-enable" id="accbtn-enable">Enable</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
     
     <?php 
        include("partials/footer.php");
      ?>
  
<script>
    document.addEventListener("DOMContentLoaded", () => {
    // Get elements
    const newBtn = document.querySelector("#newacc");
    const editBtn = document.querySelector("#editacc");
    const cancelBtn = document.querySelector("#cancelaccbtn");
    const saveBtn = document.querySelector("#addaccbtn");
    const editaccBtn = document.querySelector("#editaccbtn");
    const title = document.querySelector("h2");
    const changeAccBtn = document.querySelector(".changeaccbtn");
    const verifyBtn = document.querySelector(".accverifybtn");
    const emailInput = document.querySelector("input[name='user_emails']");
    const hiddenEmailInput = document.getElementById("hidden_user_emails");
    const inputFields = document.querySelectorAll("input[type='text']:not(#client-id):not(.search-input):not(#disabled-search-input), input[type='password'], select:not(#roleFilter)");
    const disableBtn = document.querySelector("#disableacc");
    const generateBtn = document.querySelector(".generateaccbtn");
    const passwordField = document.querySelector("input[name='user-pass']");
    const seePassword = document.querySelector("#see");
    const roleSelect = document.querySelector("#role"); // Added specific reference to the role dropdown


    let isEditMode = false;
    let isNewMode = false;
    let originalEmail = "";

    // Function to disable all input fields
    const disableFields = () => {
        inputFields.forEach(input => input.setAttribute("disabled", "true"));
        emailInput.setAttribute("disabled", "true");
    };

    // Function to enable all input fields
    const enableFields = () => {
        inputFields.forEach(input => input.removeAttribute("disabled"));
    };

    // Function to clear input fields
    const clearFields = () => {
        inputFields.forEach(input => {
            if (input.type === "text" || input.type === "password") {
                input.value = "";
            } else if (input.tagName === "SELECT") {
                input.selectedIndex = 0;
            }
        });
        emailInput.value = "";
        originalEmail = "";
    };

    // Function to generate a random password
    const generatePassword = () => {
        const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const lowercase = 'abcdefghijklmnopqrstuvwxyz';
        const numbers = '0123456789';
        const symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?';
        const allChars = uppercase + lowercase + numbers + symbols;
        let password = '';

        // Ensure at least one character from each category
        password += uppercase[Math.floor(Math.random() * uppercase.length)];
        password += lowercase[Math.floor(Math.random() * lowercase.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];
        password += symbols[Math.floor(Math.random() * symbols.length)];

        // Fill remaining characters
        for (let i = 4; i < 12; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }

        // Shuffle the password to mix the fixed characters
        return password.split('').sort(() => Math.random() - 0.5).join('');
    };

    // Toggle password visibility
    seePassword.addEventListener("click", () => {
        if (passwordField.type === "password") {
            passwordField.type = "text";
            seePassword.src = "/admin/assets/hide.png";
        } else {
            passwordField.type = "password";
            seePassword.src = "/admin/assets/see.png";
        }
    });

    // Set initial state
    disableFields();
    verifyBtn.style.display = "none";
    generateBtn.style.display = "none";
    
    // Hide the change button completely - as per new requirement
    changeAccBtn.style.display = "none";

    // Function to toggle button visibility and form state
    const toggleButtons = (mode) => {
        // Reset to default state
        [newBtn, editBtn].forEach(btn => (btn.style.display = "inline-block"));
        [saveBtn, editaccBtn, cancelBtn].forEach(btn => (btn.style.display = "none"));
        disableBtn.style.display = "inline-block";
        generateBtn.style.display = "none";
        verifyBtn.style.display = "none";
        
        // Always hide change button
        changeAccBtn.style.display = "none";

        if (mode === "new") {
            title.textContent = "New Account";
            newBtn.style.display = "none";
            editBtn.style.display = "none";
            saveBtn.style.display = "inline-block";
            cancelBtn.style.display = "inline-block";
            disableBtn.style.display = "none";
            generateBtn.style.display = "inline-block";
            isEditMode = true;
            isNewMode = true;

            enableFields();
            clearFields();
            
            // New accounts need the Verify button initially visible
            verifyBtn.style.display = "inline-block";
        } else if (mode === "edit") {
            title.textContent = "Edit Account";
            newBtn.style.display = "none";
            editBtn.style.display = "none";
            editaccBtn.style.display = "inline-block";
            cancelBtn.style.display = "inline-block";
            disableBtn.style.display = "none";
            generateBtn.style.display = "inline-block";
            isEditMode = true;
            isNewMode = false;
            
            enableFields();
            // Store original email for comparison
            originalEmail = emailInput.value;
            roleSelect.setAttribute("disabled", "true"); // Keep role disabled in edit mode
        } else if (mode === "cancel") {
            title.textContent = "Accounts Information";
            isEditMode = false;
            isNewMode = false;
            clearFields();
            disableFields();
        
            emailInput.value = "";
            emailInput.setAttribute("type", "text");
            emailInput.setAttribute("placeholder", "Email Address");
            emailInput.setAttribute("disabled", "true"); 
            verifyBtn.textContent = "Verify";
            verifyBtn.style.backgroundColor = "";
            verifyBtn.style.display = "none";
        }        
    };

    // Show verify button when user types a new email
    emailInput.addEventListener("input", () => {
        if (isEditMode || isNewMode) {
            // Only show verify button if the email has changed from original
            if (emailInput.value !== originalEmail) {
                verifyBtn.style.display = "inline-block";
            } else {
                verifyBtn.style.display = "none";
            }
        }
    });

    // Event listener for Generate Password button
    generateBtn.addEventListener("click", () => {
        passwordField.value = generatePassword();
    });

    // Button event listeners
    newBtn.addEventListener("click", () => toggleButtons("new"));
    editBtn.addEventListener("click", () => toggleButtons("edit"));
    cancelBtn.addEventListener("click", () => toggleButtons("cancel"));

    // Table row interaction
    // Table row interaction
document.querySelectorAll(".clickable-row").forEach(row => {
    row.addEventListener("click", function () {
        if (isNewMode) return;

        document.querySelectorAll(".clickable-row").forEach(r => r.classList.remove("selected-row"));
        this.classList.add("selected-row");

        let fullName = this.getAttribute("data-fullname");
        let email = this.getAttribute("data-email");
        let suffix = this.getAttribute("data-suffix");
        let ClientID = this.getAttribute("data-ClientID");
        let roleId = this.getAttribute("data-roleid"); 

        let nameParts = fullName.split(" ");
        let lastName = nameParts[0] ? nameParts[0].replace(",", "") : "";
        
        let suffixes = ["Jr.", "Sr.", "II", "III", "IV"];
        let suffixIndex = nameParts.findIndex(part => suffixes.includes(part));
        
        if (suffixIndex !== -1) {
            suffix = nameParts[suffixIndex];
            nameParts.splice(suffixIndex, 1);
        }

        let firstName = nameParts[1] || "";
        let middleName = nameParts.length > 2 ? nameParts.slice(2).join(" ") : "";

        document.querySelector("input[name='client-id']").value = ClientID;
        document.querySelector("input[name='user-firstname']").value = firstName;
        document.querySelector("input[name='user-middlename']").value = middleName;
        document.querySelector("input[name='user-lastname']").value = lastName;
        document.querySelector("input[name='user_emails']").value = email;
        document.querySelector("input[name='hidden-user-emails']").value = email;
        document.querySelector("select[name='role']").value = roleId;
        document.querySelector("select[name='suffix']").value = suffix;
        
        // Store original email for comparison
        originalEmail = email;
    });

    // Double-click to clear code remains the same...
});

    // Clear highlights when going back
    document.querySelector("#backButton").addEventListener("click", function () {
        document.querySelectorAll(".clickable-row").forEach(r => r.classList.remove("selected-row"));
    });
});

</script>
</body>
</html>