<?php
// © 2026 Aboubacar Sidick Meite (ApollonASM8977) — All Rights Reserved
require_once __DIR__ . '/security.php';
$userId = require_login();
$balance = db_row($conn, 'SELECT balance FROM atlasin WHERE id = ?', 'i', $userId)['balance'] ?? 0;
// Last 3 transactions of this user, with sender and receiver names
$result = db_query($conn, "SELECT t.timestamp, a1.name AS sender_name, a1.phone AS sender_phone, a2.name AS receiver_name, a2.phone AS receiver_phone,
           (t.amount - t.fees) AS amount, t.transaction_number AS trans_id
    FROM transaction t
    JOIN atlasin a1 ON t.sender = a1.id
    JOIN atlasin a2 ON t.receiver = a2.id
    WHERE t.sender = ? OR t.receiver = ?
    ORDER BY t.timestamp DESC
    LIMIT 3", 'ii', $userId, $userId);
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
				<p id="name">Welcome, <span></span>
				</p>
			</div>
			<div class="right-side">
				<a href="Assistance.php">Assistance</a>
				<a href="updateProfile.php">Profile</a>
				<a href="transactionDetail.php">Transaction Details</a>
				<a href="logout.php">Logout</a>
			</div>
		</header>
		<main>
			<div class="container">
				<div class="balance-section">
					<h2>Your Balance</h2>
					<p class="amount"> <?php echo number_format($balance, 0, '', ','); ?> FCFA</p>
					<button id="toggle-balance" onclick="toggleBalance()">Hide Balance</button>
				</div>

				<button class="send-money-button"><a href="SendMoney.php">Send Money</a></button>
				<div class="transactions-section">
					<h2>Recent Transactions</h2>
					<table>
						<thead>
							<tr>
								<th>Date</th>
								<th>Sender</th>
								<th>Sender Phone</th>
								<th>Receiver</th>
								<th>Receiver Phone</th>
								<th>Amount</th>
								<th>Trans_id</th>
							</tr>
						</thead>
						<tbody>
							<?php while ($row = mysqli_fetch_assoc($result)) { ?>
								<tr>
									<td><?= e($row['timestamp']) ?></td>
									<td><?= e($row['sender_name']) ?></td>
									<td><?= e($row['sender_phone']) ?></td>
									<td><?= e($row['receiver_name']) ?></td>
									<td><?= e($row['receiver_phone']) ?></td>
									<td><?php echo number_format($row['amount'], 0, '', ','); ?> FCFA</td>
									<td><?= e($row['trans_id']) ?></td>
                    </tr>
								</tr>
							<?php } ?>
						</tbody>
					</table>
					<a href="transactionDetail.php">See More</a>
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