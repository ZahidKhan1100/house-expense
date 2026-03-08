<?php

namespace App\Services;

class ExpenseCalculator
{

    public function calculate($data)
    {

        $users = $data['users'];
        $expenses = $data['expenses'];

        $totals = [
            'groceries' => 0,
            'rent' => 0,
            'meat' => 0
        ];

        $spent = [];

        foreach ($users as $user) {
            $spent[$user['name']] = 0;
        }

        foreach ($expenses as $expense) {

            $totals[$expense['type']] += $expense['amount'];

            $spent[$expense['user']] += $expense['amount'];
        }

        $peopleCount = count($users);

        $meatEaters = array_filter($users, function ($u) {
            return $u['meat'] == true;
        });

        $meatCount = count($meatEaters);

        $share = [
            'groceries' => round($totals['groceries'] / $peopleCount, 2),
            'rent' => round($totals['rent'] / $peopleCount, 2),
            'meat' => round($totals['meat'] / $meatCount, 2)
        ];

        $result = [];

        foreach ($users as $user) {

            $shouldPay = $share['groceries'] + $share['rent'];

            if ($user['meat']) {
                $shouldPay += $share['meat'];
            }

            $balance = round($spent[$user['name']] - $shouldPay, 2);

            $result[] = [
                'name' => $user['name'],
                'spent' => $spent[$user['name']],
                'shouldPay' => $shouldPay,
                'balance' => $balance
            ];
        }

        $transactions = $this->settle($result);

        return [
            'balances' => $result,
            'transactions' => $transactions
        ];
    }

    private function settle($balances)
    {
        $creditors = [];
        $debtors = [];

        foreach ($balances as $person) {

            if ($person['balance'] > 0) {
                $creditors[] = [
                    'name' => $person['name'],
                    'amount' => $person['balance']
                ];
            }

            if ($person['balance'] < 0) {
                $debtors[] = [
                    'name' => $person['name'],
                    'amount' => abs($person['balance'])
                ];
            }
        }

        $transactions = [];

        $i = 0;
        $j = 0;

        while ($i < count($debtors) && $j < count($creditors)) {

            $payAmount = min($debtors[$i]['amount'], $creditors[$j]['amount']);

            $transactions[] = [
                'from' => $debtors[$i]['name'],
                'to' => $creditors[$j]['name'],
                'amount' => round($payAmount, 2)
            ];

            $debtors[$i]['amount'] -= $payAmount;
            $creditors[$j]['amount'] -= $payAmount;

            if ($debtors[$i]['amount'] == 0) {
                $i++;
            }

            if ($creditors[$j]['amount'] == 0) {
                $j++;
            }
        }

        return $transactions;
    }
}
