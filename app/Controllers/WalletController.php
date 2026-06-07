<?php
namespace App\Controllers;

use App\Core\Controller;

class WalletController extends Controller {

    public function index() {
        $this->checkModule('toggle_wallet');
        $this->checkAuth();

        $user_id = $_SESSION['user_id'];

        // Wallet Balance
        $stmt = $this->db->prepare("SELECT 
            SUM(CASE WHEN type = 'credit' AND status = 'approved' THEN amount ELSE 0 END) - 
            SUM(CASE WHEN type = 'debit' AND status IN ('approved', 'pending') THEN amount ELSE 0 END) as balance 
            FROM transactions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wallet_balance = $stmt->fetchColumn() ?? 0.00;

        // Fetch user transaction history
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id]);
        $transactions = $stmt->fetchAll();

        $this->render('dashboard/wallet', [
            'wallet_balance' => max(0, $wallet_balance),
            'transactions' => $transactions
        ]);
    }

    public function withdraw() {
        $this->checkModule('toggle_withdrawals');
        $this->checkAuth();
        $this->validateCsrf();

        $user_id = $_SESSION['user_id'];
        $amount = floatval($_POST['amount'] ?? 0.00);
        $method = trim($_POST['method'] ?? '');
        $details = trim($_POST['details'] ?? '');

        // Load minimum withdrawal config
        $minWithdrawal = floatval($this->settings['min_withdrawal'] ?? 5.00);

        if ($amount < $minWithdrawal) {
            die("Minimum withdrawal amount is " . $minWithdrawal . " " . ($this->settings['currency'] ?? 'USD'));
        }

        // Check current balance
        $stmt = $this->db->prepare("SELECT 
            SUM(CASE WHEN type = 'credit' AND status = 'approved' THEN amount ELSE 0 END) - 
            SUM(CASE WHEN type = 'debit' AND status IN ('approved', 'pending') THEN amount ELSE 0 END) as balance 
            FROM transactions WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $balance = $stmt->fetchColumn() ?? 0.00;

        if ($amount > $balance) {
            die("Insufficient wallet balance.");
        }

        // Record a debit withdrawal pending transaction
        $stmt = $this->db->prepare("INSERT INTO transactions (user_id, type, amount, reference_type, description, status) VALUES (?, 'debit', ?, 'withdrawal', ?, 'pending')");
        if ($stmt->execute([$user_id, $amount, "Withdrawal request via " . strtoupper($method) . " | Details: " . $details])) {
            $this->redirect('/wallet');
        } else {
            die("Withdrawal request failed.");
        }
    }
}
