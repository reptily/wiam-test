<?php

namespace app\repositories;

use app\core\collections\LoanCollection;
use app\core\entities\Loan;
use app\core\enums\LoanStatus;
use app\core\repositories\LoanRepositoryInterface;
use app\mappers\LoanMapper;
use app\models\Loan as LoanModel;
use yii\db\Expression;

class LoanRepository implements LoanRepositoryInterface
{
    private LoanMapper $mapper;

    public function __construct()
    {
        $this->mapper = new LoanMapper();
    }

    public function save(Loan $loan): Loan
    {
        $model = $this->mapper->toModel($loan);

        if ($loan->getId() === null) {
            $model->insert();
        } else {
            $model = LoanModel::findOne($loan->getId());
            $this->mapper->updateModelFromEntity($loan, $model);
            $model->update();
        }

        $loan->setId($model->id);

        return $loan;
    }

    public function findById(int $id, bool $lock = false): ?Loan
    {
        $query = LoanModel::find()->where(['id' => $id]);

        if ($lock) {
            $command = $query->createCommand();
            $sql = $command->getSql() . ' FOR UPDATE';
            $model = LoanModel::findBySql($sql, $command->params)->one();
        } else {
            $model = $query->one();
        }

        if ($model === null) {
            return null;
        }

        return $this->mapper->toEntity($model);
    }


    public function findByUserId(int $userId): LoanCollection
    {
        $models = LoanModel::findAll(['user_id' => $userId]);

        $loans = new LoanCollection();
        foreach ($models as $model) {
            $loans->add($this->mapper->toEntity($model));
        }

        return $loans;
    }

    public function delete(Loan $loan): bool
    {
        $model = LoanModel::findOne($loan->getId());

        if ($model === null) {
            return false;
        }

        return $model->delete() !== false;
    }

    public function findAll(): LoanCollection
    {
        $models = LoanModel::find()->all();

        $loans = new LoanCollection();
        foreach ($models as $model) {
            $loans->add($this->mapper->toEntity($model));
        }

        return $loans;
    }

    public function findForProcessorLoan(int $batchSize = 100): iterable
    {
        $query = LoanModel::find()
            ->where(['status' => null])
            ->orderBy(['id' => SORT_ASC]);

        $sql = $query->createCommand()->getRawSql() . ' FOR UPDATE SKIP LOCKED';

        foreach (LoanModel::findBySql($sql)->each($batchSize) as $model) {
            yield $this->mapper->toEntity($model);
        }
    }

    public function hasApprovedLoans(int $userId): bool
    {
        $loan = LoanModel::find()
            ->select([new Expression('1')])
            ->where(['status' => LoanStatus::APPROVED->value, 'user_id' => $userId])
            ->limit(1)
            ->one();

        return $loan !== null;
    }
}