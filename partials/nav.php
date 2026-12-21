<div class="nav-cont">
    <div class="logo">
        <img src="../assets/acsys-white.png">
    </div>
    <div class="navs">
        <ul class="btn-top">
            <span class="switcher switch"></span>
            <a href="/index.php#dashboard" id="dash">
                <li class="active">
                    <span class="dash active"></span>
                    <p>Dashboard</p>
                </li>
            </a>
            <a href="/books.php" id="books">
                <li>
                    <span class="books"></span>
                    <p>Books</p>
                </li>
            </a>
            <a href="/reports.php" id="reports">
                <li>
                    <span class="reports"></span>
                    <p>Reports</p>
                </li>
            </a>
            <a href="/coa.php" id="coa">
                <li>
                    <span class="coa"></span>
                    <p>Chart of Accounts</p>
                </li>
            </a>
            

            <?php if ($_SESSION['user_role'] !== "3") { ?>
                <!-- Hide these links from Bookkeepers -->
                <a href="/actlogs.php" id="actlogs">
                    <li>
                        <span class="actlogs"></span>
                        <p>Activity Logs</p>
                    </li>
                </a>
                <a href="/bkeep.php" id="bkeep">
                    <li>
                        <span class="bkeep"></span>
                        <p>Bookkeepers</p>
                    </li>
                </a>
            <?php } ?>
            
        </ul>

        <ul class="btn-bot">
        <?php if ($_SESSION['user_role'] !== "3") { ?>
                <!-- Show general profile page only if NOT a Bookkeeper -->
                <a href="/profiles.php" id="profiles">
                    <li>
                        <span class="user"></span>
                        <p>Profile</p>
                    </li>
                </a>
            <?php } ?>

            <?php if ($_SESSION['user_role'] === "3") { ?>
                <!-- Show Bookkeeper Profile only for Bookkeepers -->
                <a href="/bkeepprof.php" id="bkeepprof">
                    <li>
                        <span class="user"></span>
                        <p>Profile</p>
                    </li>
                </a>
            <?php } ?>
            <a href="/partials/logreg/logout.php">
                <li>
                    <span class="logout"></span>
                    <p>Logout</p>
                </li>
            </a>
        </ul>
    </div>
</div>
