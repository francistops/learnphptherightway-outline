<?php

declare(strict_types=1);

use App\App;
use App\Config;
use App\Controllers\HomeController;
use App\Controllers\TransactionController;
use App\Router;

require_once __DIR__ . '/../vendor/autoload.php';


//phpinfo();

//$t1= (new TransactionController(100, 't1'))
//->addTax(8)
//->applyDiscount(10);
//
//$t2 = (new TransactionController(100, 't2'))
//->addTax(15)
//->applyDiscount(20);
//var_dump($t1->getAmount(), $t2->getamount());

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

const STORAGE_PATH = __DIR__ . '/../storage';
const VIEW_PATH = __DIR__ . '/../views';

$router = new Router();

$router
    ->get('/', [HomeController::class, 'index'])
    ->get('/transactions', [HomeController::class, 'transactions'])
    ->post('/upload', [HomeController::class, 'upload'])
    ->get('/invoices', [HomeController::class, 'index'])
    ->get('/invoices/create', [HomeController::class, 'create'])
    ->post('/invoices/create', [HomeController::class, 'store'])
    ->get('/test', [HomeController::class, 'getTransactions'])
;


new App(
    $router,
    ['uri' => $_SERVER['REQUEST_URI'], 'method' => $_SERVER['REQUEST_METHOD']],
    new Config($_ENV)
)->run();





// $files = getTransactionFiles(FILES_PATH);

// $transactions = [];
// foreach ($files as $file) {
//     $transactions = array_merge($transactions, getTransactions($file, 'extractTransaction'));
// }

// $totals = calculateTotals($transactions);
