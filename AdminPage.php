<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$userId = require_admin($conn);
$balance = db_row($conn, 'SELECT balance FROM atlasin WHERE id = ?', 'i', $userId)['balance'] ?? 0;
// Latest fees collected
$result = db_query($conn, "SELECT t.timestamp, t.sender, t.fees, u.name AS sender_name, u.phone AS sender_phone
    FROM transaction t
    INNER JOIN atlasin u ON t.sender = u.id
    WHERE t.fees > 0
    ORDER BY t.timestamp DESC
    LIMIT 4");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Atlas Money</title>
    <link rel="stylesheet" type="text/css" href="atlas.css">
</head>
<body>
<header>
    <div class="left-side">
        <h1>
            <span class="ATLAS">ATLAS</span>
            <span class="MONEY">MONEY</span>
        </h1>
        <p id="name">Welcome, <span><?= e($_SESSION['name'] ?? '') ?></span></p>
    </div>
    <div class="right-side">
        <a href="AdminFees.php">Transaction Details</a>
        <a href="logout.php">Logout</a>
    </div>
</header>
<main>
    <div class="container">
	<div class="container">
				<div class="balance-section">
					<h2>Your Balance</h2>
					<p class="amount"> <?php echo number_format($balance, 0, '', ','); ?> FCFA</p>
					<button id="toggle-balance" onclick="toggleBalance()">Hide Balance</button>
				</div>

				<button class="send-money-button"><a href="Withdraw.php">Withdraw</a></button>
        <div class="transactions-section">
            <h2>All Fees</h2>
            <table>
                <thead>
                <tr>
                    <th>Date</th> 
                    <th>Sender</th>
                    <th>Sender Phone</th>
                     <th>Fee Amount</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= e($row['timestamp']) ?></td>
                        <td><?= e($row['sender_name']) ?></td>
                        <td><?= e($row['sender_phone']) ?></td>
						<td><?php echo number_format($row['fees'], 0, '', ','); ?> FCFA</td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
					<a href="AdminFees.php">See More</a>
				</div>
			</div>
		</main>

		<script>
			const nameElement = document.getElementById('name');
			const userName = <?= js((string) ($_SESSION['name'] ?? '')) ?>;
			let currentIndex = 0;

			setInterval(() => {
				nameElement.style.fontFamily = 'monospace';
				nameElement.style.fontSize = '24px';
				nameElement.innerText = userName.slice(currentIndex) + ' ' + userName.slice(0, currentIndex);
				currentIndex = (currentIndex + 1) % userName.length;
			}, 300);
		</script>
		<script>
			const balanceElement = document.querySelector('.amount');
			const toggleBalanceButton = document.getElementById('toggle-balance');
			let isBalanceVisible = true;

			function toggleBalance() {
				if (isBalanceVisible) {
					balanceElement.textContent = '*'.repeat(balanceElement.textContent.length);
					toggleBalanceButton.innerText = 'Show Balance';
				} else {
					balanceElement.style.visibility = 'visible';
					balanceElement.textContent = <?= js(number_format((float) $balance, 0, '', ',') . ' FCFA') ?>;
					toggleBalanceButton.innerText = 'Hide Balance';
				}
				isBalanceVisible = !isBalanceVisible;
			}
		</script>



	</body>

	</html>
<?php
mysqli_close($conn);
?>