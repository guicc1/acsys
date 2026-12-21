<?php 
    session_start(); 
?>

<div class="balance-sheet-container">
        <h2 id="businessTitle">
            <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
        </h2>
        <p class="report-title">Balance Sheet</p>
        <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

            <!-- Assets Section -->
            <div class="section">
                <h3>Assets</h3>

                <!-- Current Assets -->
                <h4>Current Assets</h4>
                <table>
                    <tr><td>Cash</td><td class="amount">₱1,358,400</td></tr>
                    <tr><td>Office Supplies</td><td class="amount">2,500</td></tr>
                    <tr><td>Prepaid Insurance</td><td class="amount">12,000</td></tr>
                    <tr class="total-row"><td><strong>Total Current Assets</strong></td><td class="amount">₱1,372,900</td></tr>
                </table>

                <!-- Non-Current Assets -->
                <h4>Non-current Assets</h4>
                <table>
                    <tr><td>Service Vehicle</td><td class="amount">₱600,000</td></tr>
                    <tr><td>Computer Equipment</td><td class="amount">10,000</td></tr>
                    <tr class="total-row"><td><strong>Total Non-current Assets</strong></td><td class="amount">₱610,000</td></tr>
                </table>

                
                <table>
                    <tr class="final-total"><td><strong>Total Assets</strong></td><td class="amount">₱1,982,900</td></tr>
                </table>
                
            </div>

            <!-- Liabilities Section -->
            <div class="section">
                <h3>Liabilities</h3>
                
                <!-- Current Liabilities -->
                <h4>Current Liabilities</h4>
                <table>
                    <tr><td>Accounts Payable</td><td class="amount">₱2,500</td></tr>
                    <tr><td>Notes Payable</td><td class="amount">389,000</td></tr>
                    <tr class="total-row"><td><strong>Total Liabilities</strong></td><td class="amount">₱391,500</td></tr>
                </table>
            </div>

            <!-- Owner's Equity -->
            <div class="section">
                <h3>Owner's Equity</h3>
                <table>
                    <tr><td>Chimie, Capital, Aug. 31, 2018</td><td class="amount">₱1,591,400</td></tr>
                    <tr class="final-total-row"><td><strong>Total Liabilities and Owner's Equity</strong></td><td class="amount">₱1,982,900</td></tr>
                </table>
            </div>
        </div>
    </div>




    <div class="cash-flow-container">
    <h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
        <p class="report-title">Statement of Cash Flows</p>
        <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

        <!-- Operating Activities -->
        <div class="section">
            <h3>Operating Activities</h3>
            <table>
                <tr><td>Net income</td><td class="amount">₱ 0</td></tr>
                <tr><td>Increase in supplies</td><td class="amount">(₱ 150)</td></tr>
                <tr><td>Increase in accounts payable</td><td class="amount">₱ 150</td></tr>
                <tr class="total-row"><td><strong>Net cash provided (used) by operating activities</strong></td><td class="amount">₱ 0</td></tr>
            </table>
        </div>

        <!-- Investing Activities -->
        <div class="section">
            <h3>Investing Activities</h3>
            <table>
                <tr><td class="amount">0</td></tr>
            </table>
        </div>

        <!-- Financing Activities -->
        <div class="section">
            <h3>Financing Activities</h3>
            <table>
                <tr><td>Net increase in cash</td><td class="amount">₱ 0</td></tr>
                <tr><td>Cash at the beginning of the month</td><td class="amount">₱ 2,100</td></tr>
                <tr class="final-total"><td><strong>Cash at the end of the month</strong></td><td class="amount">₱ 2,100</td></tr>
            </table>
        </div>
    </div>
    



    <div class="income-statement-container">
    <h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
    <p class="report-title">Income Statement</p>
    <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

    <!-- Revenue Section -->
    <div class="section">
        <table>
            <tr><td><strong>Service Revenues</strong></td><td class="amount">₱135,000</td></tr>
        </table>
    </div>

    <!-- Expenses Section -->
    <div class="section">
        <h3>Less: Expenses</h3>
        <table>
            <tr><td>Utilities Expense</td><td class="amount">₱1,600</td></tr>
            <tr><td>Charitable Contribution Expense</td><td class="amount">₱10,000</td></tr>
            <tr><td>Rent Expense</td><td class="amount">₱15,000</td></tr>
            <tr><td>Salaries Expense</td><td class="amount">₱12,000</td></tr>
            <tr class="total-row"><td><strong>Total Expenses</strong></td><td class="amount">₱38,600</td></tr>
        </table>
    </div>

    <!-- Profit Section -->
    <div class="section">
        <table>
            <tr class="final-total-row"><td><strong>Profit</strong></td><td class="amount">₱96,400</td></tr>
        </table>
    </div>
</div>



<div class="changes-equity-container">
<h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
    <p class="report-title">Statement of Changes in Equity</p>
    <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

    <div class="section">
        <table>
            <tr><td>Chimie, Capital, Aug. 1, 2018</td><td class="amount">₱1,500,000</td></tr>
            <tr><td><strong>Add:</strong> Additional Investment</td><td class="amount">₱0</td></tr>
            <tr><td>Profit</td><td class="amount">₱96,400</td></tr>
            <tr class="total-row"><td><strong>Total</strong></td><td class="amount">₱1,596,400</td></tr>
            <tr><td>Less: Withdrawals</td><td class="amount">₱5,000</td></tr>
            <tr class="final-total-row"><td><strong>Chimie, Capital, Aug. 31, 2018</strong></td><td class="amount">₱1,591,400</td></tr>
        </table>
    </div>
</div>







<div class="trial-balance-container">
<h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
    <p class="report-title">Trial Balance</p>
    <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

    <div class="section">
        <table>
            <tr><th>Account Titles</th><th>Debit</th><th>Credit</th></tr>
            <tr><td>Cash</td><td class="amount">₱1,358,400</td><td></td></tr>
            <tr><td>Office Supplies</td><td class="amount">₱2,500</td><td></td></tr>
            <tr><td>Prepaid Insurance</td><td class="amount">₱12,000</td><td></td></tr>
            <tr><td>Service Vehicle</td><td class="amount">₱600,000</td><td></td></tr>
            <tr><td>Computer Equipment</td><td class="amount">₱10,000</td><td></td></tr>
            <tr><td>Accounts Payable</td><td></td><td class="amount">₱2,500</td></tr>
            <tr><td>Notes Payable</td><td></td><td class="amount">₱389,000</td></tr>
            <tr><td>Chimie, Capital</td><td></td><td class="amount">₱1,500,000</td></tr>
            <tr><td>Chimie, Withdrawals</td><td class="amount">₱5,000</td><td></td></tr>
            <tr><td>Service Revenues</td><td></td><td class="amount">₱135,000</td></tr>
            <tr><td>Utilities Expense</td><td class="amount">₱1,600</td><td></td></tr>
            <tr><td>Charitable Contribution Expense</td><td class="amount">₱10,000</td><td></td></tr>
            <tr><td>Rent Expense</td><td class="amount">₱15,000</td><td></td></tr>
            <tr><td>Salaries Expense</td><td class="amount">₱12,000</td><td></td></tr>
            <tr class="final-total-row"><td><strong>Total</strong></td><td class="amount">₱2,026,500</td><td class="amount">₱2,026,500</td></tr>
        </table>
    </div>
</div>








<div class="general-journal-container">
<h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
    <p class="report-title">General Journal</p>
    <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

    <div class="section">

    </div>
</div>



















    
<div class="general-ledger-container">
<h2 id="businessTitle">
        <?= isset($_SESSION["selectedBusiness"]) ? $_SESSION["selectedBusiness"] : "Select a Business"; ?>
    </h2>
    <p class="report-title">General Ledger</p>
    <p class="report-date">For the Month ended <span id="reportDate">
            <?= isset($_SESSION["dates"]) ? date("F Y", strtotime($_SESSION["dates"] . "-01")) : ""; ?></span></p>

    <div class="section">
    
    </div>
</div>