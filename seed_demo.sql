-- Atlas Money demo data, 100% fictitious (names, e-mails at example.com, numbers). LOCAL DEMO ONLY:
-- never import this file on a real server. Import schema.sql first.
-- Accounts 2 to 4 share the demo password written in README.md, stored hashed (password_hash, bcrypt).
-- Account 1 (administrator, receives the fees) has no usable password ("!" never matches): set one as
-- README.md says.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

INSERT INTO `atlasin` (`id`, `name`, `email`, `phone`, `password`, `balance`, `is_admin`, `role`) VALUES
(1, 'Administrator', 'admin.demo@example.com', '0100000001', '!', 0.00, 1, 'user'),
(2, 'Awa Demo', 'awa.demo@example.com', '0100000002', '$2y$12$haNY3EGLOA7EdFZlVaxBCOnynbs0BqFxWn0lCyEa9UIjncFb5LTxC', 150000.00, 0, 'user'),
(3, 'Koffi Demo', 'koffi.demo@example.com', '0100000003', '$2y$12$/fhs82TbJx9zpPLw3kEOeOAFSKjeTVMhxBUdrGosxTBwp1r/6uMji', 75000.00, 0, 'user'),
(4, 'Agent Demo', 'agent.demo@example.com', '0100000004', '$2y$12$VxqTv3RGBUWXuW2K3xpQ6uTHulCJzOahJxLVXmrsJRtQR7W3u7Ktq', 0.00, 0, 'agent');

INSERT INTO `transaction` (`transaction_number`, `sender`, `receiver`, `timestamp`, `amount`, `fees`) VALUES
('demo00000000001', 2, 3, '2026-01-05 09:49:06', 25000.00, 250.00),
('demo00000000002', 3, 2, '2026-01-06 10:36:26', 4500.00, 45.00);

COMMIT;
