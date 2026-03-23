<?php

namespace app\core\services;

use app\core\entities\Loan;
use app\core\repositories\LoanRepositoryInterface;
use app\core\enums\LoanStatus;

class LoanService
{
    private LoanRepositoryInterface $loanRepository;

    public function __construct(LoanRepositoryInterface $loanRepository)
    {
        $this->loanRepository = $loanRepository;
    }

    public function createLoan(int $userId, int $amount, int $term): Loan
    {
        $loan = new Loan(
            userId: $userId,
            amount: $amount,
            term: $term
        );

        return $this->loanRepository->save($loan);
    }

    public function deleteLoan(int $id): bool
    {
        $loan = $this->loanRepository->findById($id);

        if ($loan === null) {
            return false;
        }

        return $this->loanRepository->delete($loan);
    }

    public function updateStatus(int|Loan $loan, LoanStatus $status): ?Loan
    {
        if (!$loan instanceof Loan) {
            $loan = $this->loanRepository->findById($loan);
            if ($loan === null) {
                return null;
            }
        }

        $loan->setStatus($status);

        return $this->loanRepository->save($loan);
    }

    public function approving(Loan $loan): bool
    {
        return (mt_rand(1, 100) <= 10);
    }
}