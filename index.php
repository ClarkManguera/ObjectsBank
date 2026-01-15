<?php
include "classes/Account.php";
include "classes/Customer.php";

/* Step 7: Create accounts (4 accounts) */
$accounts = [
    new Account("20489446", "Checking", -20),
    new Account("20148896", "Savings", 380),
    new Account("30958211", "Payroll", 12500),
    new Account("99823114", "Emergency Fund", -1500)
];

/* Step 8: Create customer */
$customer = new Customer("Ivy", "Stone", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bank Accounts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <img src="images/mybank-logo.png" class="logo">

    <h2>NAME: <?php echo strtoupper($customer->getFullName()); ?></h2>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
            <tr>
                <td><?php echo $account->accountNumber; ?></td>
                <td><?php echo $account->accountType; ?></td>

                <?php if ($account->balance >= 0): ?>
                    <td class="credit">₱<?php echo number_format($account->balance, 2); ?></td>
                <?php else: ?>
                    <td class="overdrawn">₱<?php echo number_format($account->balance, 2); ?></td>
                <?php endif; ?>

            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
