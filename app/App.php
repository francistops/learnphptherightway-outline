<?php

declare(strict_types=1);

// Your Code

// read all the csv (same header) files in transaction_files dir
// process and store in array
// column:
//      date of transaction should be in this format "Jan 4, 2021",
//      confirmation number can be null,
//      desc,
//      amount Show income amounts in green & show expense amounts in red


// calc net expense, net income, net total
// print simple html page in views/transactions.php

function prettyPrintArray(array $array, string $color = 'black'): void
{
    echo "<pre style='color: $color;'>";
    print_r($array);
    echo '</pre>';
}


function fmtDate(string $date): string
{
    return date('M d, Y', strtotime($date));
}

function fmtAmount(string $amount): string
{
    if (str_contains($amount, '-')) {
        $color = 'red';
    } else {
        $color = 'green';
    }
    return "<span style='color: $color;'>$amount</span>";
}

function parse2float(string $numStr): int|float
{
    return (float)str_replace(['$', ','], '', $numStr);
}


date_default_timezone_set('UTC');
define('TRANSACTION_PATH', $root . 'transaction_files' . DIRECTORY_SEPARATOR);

if (! is_dir(TRANSACTION_PATH) || ! file_exists(TRANSACTION_PATH)) {
    exit(569);
}



// prettyPrintArray(pathinfo(TRANSACTION_PATH), 'red');
$transacDir = array_diff(scandir(TRANSACTION_PATH), array('.', '..'));
//prettyPrintArray($transacDir);



foreach ($transacDir as $key => $value) {
    if (is_file(TRANSACTION_PATH . $value)) {
        // prettyPrintArray(pathinfo(TRANSACTION_PATH . $value), 'purple');
        $file = fopen(TRANSACTION_PATH . $value, 'r');
        $transactionfmt = [];
        $transactionCalc = [];
        $transactionCalcExpense = [];
        $transactionCalcIncome = [];

        while (($line = fgetcsv($file, escape:'\\')) !== false) {
            if ($line[0] !== 'Date') {
                $line[0] = fmtDate($line[0]);
            } else {
                continue;
            }
            if ($line[3] !== 'Amount') {
                if (str_contains($line[3], '-')) {
                    array_push($transactionCalcExpense, parse2float($line[3]));
                } else {
                    array_push($transactionCalcIncome, parse2float($line[3]));
                }
                array_push($transactionCalc, parse2float($line[3]));
                $line[3] = fmtAmount($line[3]);
            } else {
                continue;
            }
            array_push($transactionfmt, $line);
        }
    }
    fclose($file);
}

$transactionProcessedTable =  [];
array_push(
    $transactionProcessedTable,
    $transactionfmt,
    array_sum($transactionCalc),
    array_sum($transactionCalcExpense),
    array_sum($transactionCalcIncome)
);

//prettyPrintArray($transactionProcessedTable);
return $transactionProcessedTable;
