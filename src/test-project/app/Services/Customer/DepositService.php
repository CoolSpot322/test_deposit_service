<?php

namespace App\Services\Customer;

use App\Enum\TransactionStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Customer\ {
    Customer,
    Transaction
};

class DepositService
{
    public function handleDeposit(array $data)
    {
        Transaction::create([
            'id' => Str::uuid(),
            'customer_id' => $data['customer_id'],
            'type' => 'deposit',
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'blockchain_txid' => $data['txid'],
            'status' => 'pending',
            'confirmations' => 0
        ]);
    }

    public function confirmDeposit(Transaction $transaction, int $confirmations)
    {
        if ($confirmations < config('crypto.min_confirmations')) {
            return;
        }

        DB::transaction(function () use ($transaction, $confirmations) {
            $transaction = Transaction::lockForUpdate()
                ->where('id', $transaction->id)
                ->where('status', TransactionStatus::Pending)
                ->firstOrFail();

            $customer = Customer::lockForUpdate()->find($transaction->customer_id);

            $customer->available_balance = bcadd(
                $customer->available_balance,
                $transaction->amount,
                18
            );

            $customer->save();

            $transaction->update([
                'status' => TransactionStatus::Confirmed,
                'confirmations' => $confirmations
            ]);
        });
    }

    public function createWithdrawal(Customer $customer, string $amount, string $referenceId)
    {
        if (!is_numeric($amount) || bccomp($amount, '0', 18) <= 0) {
            throw new \InvalidArgumentException('Invalid amount');
        }

        return DB::transaction(function () use ($customer, $amount, $referenceId) {
            if (Transaction::where('reference_id', $referenceId)->exists()) {
                throw new \Exception('Duplicate operation');
            }

            $customer = Customer::lockForUpdate()->find($customer->id);

            if (bccomp($customer->available_balance, $amount, 18) < 0) {
                throw new \Exception('Insufficient funds');
            }

            $customer->available_balance = bcsub($customer->available_balance, $amount, 18);
            $customer->locked_balance = bcadd($customer->locked_balance, $amount, 18);

            $customer->save();

            Transaction::create([
                'id' => Str::uuid(),
                'customer_id' => $customer->id,
                'type' => 'withdrawal',
                'amount' => $amount,
                'status' => TransactionStatus::Pending,
                'reference_id' => $referenceId
            ]);

            return true;
        });
    }

    public function confirmWithdrawal(Transaction $transaction, string $txid)
    {
        DB::transaction(function () use ($transaction, $txid) {
            $transaction = Transaction::lockForUpdate()
                ->where('id', $transaction->id)
                ->where('status', TransactionStatus::Pending)
                ->firstOrFail();

            $customer = Customer::lockForUpdate()->find($transaction->customer_id);

            if (bccomp($customer->locked_balance, $transaction->amount, 18) < 0) {
                throw new \Exception('Locked balance inconsistency');
            }

            $customer->locked_balance = bcsub(
                $customer->locked_balance,
                $transaction->amount,
                18
            );

            $customer->save();

            $transaction->update([
                'status' => TransactionStatus::Confirmed,
                'blockchain_txid' => $txid
            ]);
        });
    }

    public function failWithdrawal(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $transaction = Transaction::lockForUpdate()
                ->where('id', $transaction->id)
                ->where('status', TransactionStatus::Pending)
                ->firstOrFail();

            $customer = Customer::lockForUpdate()->find($transaction->customer_id);

            if (bccomp($customer->locked_balance, $transaction->amount, 18) < 0) {
                throw new \Exception('Locked balance inconsistency');
            }

            $customer->locked_balance = bcsub(
                $customer->locked_balance,
                $transaction->amount,
                18
            );

            $customer->available_balance = bcadd(
                $customer->available_balance,
                $transaction->amount,
                18
            );

            $customer->save();

            $transaction->update([
                'status' => TransactionStatus::Failed
            ]);
        });
    }
}