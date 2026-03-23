<?php

namespace app\core\collections;

use app\core\entities\Loan;
use Reptily\ArrayList\ArrayList;

class LoanCollection extends ArrayList
{
    public function __construct(?array $items = null)
    {
        parent::__construct(Loan::class, $items);
    }
}