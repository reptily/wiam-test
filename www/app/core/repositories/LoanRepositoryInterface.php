<?php

namespace app\core\repositories;

use app\core\collections\LoanCollection;
use app\core\entities\Loan;

interface LoanRepositoryInterface
{
    public function save(Loan $loan): Loan;
    public function findById(int $id): ?Loan;
    public function findByUserId(int $userId): LoanCollection;
    public function hasApprovedLoans(int $userId): bool;
    public function findForProcessorLoan(): iterable;
    public function findAll(): LoanCollection;
    public function delete(Loan $loan): bool;
}