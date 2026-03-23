<?php

namespace app\jobs;

use app\core\repositories\LoanRepositoryInterface;
use Exception;
use Yii;
use yii\queue\JobInterface;

class SpawnProcessLoansJob implements JobInterface
{
    public int $batchLimit = 1000;

    public function __construct(
        private int $delay,
    ) {
    }

    public function execute($queue)
    {
        $repo = Yii::$container->get(LoanRepositoryInterface::class);
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $loans = $repo->findForProcessorLoan($this->batchLimit);

            $count = 0;
            foreach ($loans as $loan) {
                $queue->push(new ProcessLoanJob($loan->getId(), $this->delay));
                $count++;
            }

            $transaction->commit();

            if ($count === $this->batchLimit) {
                $queue->push(new self($this->delay));
            }

        } catch (Exception $exception) {
            $transaction->rollBack();
            Yii::error($exception);

            throw $exception;
        }
    }
}