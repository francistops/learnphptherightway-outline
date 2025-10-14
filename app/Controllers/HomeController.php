<?php

declare(strict_types=1);

namespace App\Controllers;

use App\View;
use App\Exceptions\MissingTransactionFile;

class HomeController
{
    public function index(): View
    {
        return View::make('index');
    }

    public function transactions(): View
    {
        return View::make('transactions');
    }

    public function upload()
    {
        $tmpPath = $_FILES['csvFile']['tmp_name'];
        $filePath = STORAGE_PATH . '/' . $_FILES['csvFile']['name'];
        move_uploaded_file($tmpPath, $filePath);
    }


    public function getTransactionFiles(string $dirPath): array
    {
        $files = [];

        foreach (scandir($dirPath) as $file) {
            if (is_dir($file)) {
                continue;
            }

            $files[] = $dirPath . $file;
        }

        return $files;
    }

    public function getTransactions(string $fileName, ?callable $transactionHandler = null): array
    {
        try {
            if (! file_exists($fileName)) {
                throw new MissingTransactionFile();
            }

            $file = fopen($fileName, 'r');

        } catch (\App\Exceptions\MissingTransactionFile $e) {
            echo $e->getMessage() . ' ' . $e->getFile() . ': ' . $e->getLine() . PHP_EOL;
            var_dump($e);
        }


        fgetcsv($file);

        $transactions = [];

        while (($transaction = fgetcsv($file)) !== false) {
            if ($transactionHandler !== null) {
                $transaction = $transactionHandler($transaction);
            }

            $transactions[] = $transaction;
        }

        return $transactions;
    }

    public function extractTransaction(array $transactionRow): array
    {
        [$date, $checkNumber, $description, $amount] = $transactionRow;

        $amount = (float) str_replace(['$', ','], '', $amount);

        return [
            'date'        => $date,
            'checkNumber' => $checkNumber,
            'description' => $description,
            'amount'      => $amount,
        ];
    }

    public function calculateTotals(array $transactions): array
    {
        $totals = ['netTotal' => 0, 'totalIncome' => 0, 'totalExpense' => 0];

        foreach ($transactions as $transaction) {
            $totals['netTotal'] += $transaction['amount'];

            if ($transaction['amount'] >= 0) {
                $totals['totalIncome'] += $transaction['amount'];
            } else {
                $totals['totalExpense'] += $transaction['amount'];
            }
        }

        return $totals;
    }


    public function formatDollarAmount(float $amount): string
    {
        $isNegative = $amount < 0;

        return ($isNegative ? '-' : '') . '$' . number_format(abs($amount), 2);
    }

    public function formatDate(string $date): string
    {
        return date('M j, Y', strtotime($date));
    }

}
