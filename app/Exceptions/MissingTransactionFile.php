<?php

declare(strict_types=1);

namespace App\Exceptions;

class MissingTransactionFile extends \Exception
{
    protected $message = 'File does not exist.';
}
