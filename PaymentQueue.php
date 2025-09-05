<?php
class PaymentQueue
{
    private $transactionQueue = [];

    public function addTransaction($total, $payment)
    {
        $this->transactionQueue[] = ['total' => $total, 'payment' => $payment];
    }

    public function processTransactions()
    {
        while (!empty($this->transactionQueue)) {
            $transaction = array_shift($this->transactionQueue); // Dequeue the first transaction
            $total = $transaction['total'];
            $payment = $transaction['payment'];

            if ($payment >= $total) {
                $change = $payment - $total;
                echo "Payment processed successfully. Change: ₱" . number_format($change, 2) . "<br>";
            } else {
                echo "Insufficient payment for transaction. Please enter a valid amount.<br>";
            }
        }
    }

    public function displayQueue()
    {
        if (empty($this->transactionQueue)) {
            echo "No pending transactions.";
        } else {
            echo "Pending transactions: " . count($this->transactionQueue);
        }
    }
}
?>
