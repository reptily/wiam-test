<?php

namespace app\jobs;

use app\core\enums\LoanStatus;
use app\core\repositories\LoanRepositoryInterface;
use app\core\services\LoanService;
use app\services\CacheApproveService;
use Exception;
use Yii;
use yii\queue\JobInterface;

class ProcessLoanJob implements JobInterface
{
    public function __construct(
        private int $loanId,
        private int $delay,
    ) {
    }

    public function execute($queue)
    {
        sleep($this->delay);

        $loanRepository = Yii::$container->get(LoanRepositoryInterface::class);
        $loanService = Yii::$container->get(LoanService::class);
        $cacheApproveService = Yii::$container->get(CacheApproveService::class);

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();
        try {
            $loan = $loanRepository->findById($this->loanId, true);

            if ($loan === null || $loan->getStatus() !== null) {
                $transaction->rollBack();

                return;
            }

            if ($cacheApproveService->hasApproved($loan->getUserId())) {
                $loanService->updateStatus($loan, LoanStatus::DECLINED);
                $transaction->commit();

                return;
            }

            $isApproved = $loanService->approving($loan);
            $status = $isApproved ? LoanStatus::APPROVED : LoanStatus::DECLINED;
            $loanService->updateStatus($loan, $status);
            $cacheApproveService->setApproved($loan->getUserId());

            $transaction->commit();
        } catch (Exception $exception) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }

            Yii::error($exception);

            throw $exception;
        }
    }
}