<?php

namespace app\mappers;

use app\core\entities\Loan;
use app\core\dtos\LoanDTO;
use app\core\enums\LoanStatus;
use app\models\Loan as LoanModel;
use DateTimeImmutable;

class LoanMapper
{
    public function toEntity(LoanModel $model): Loan
    {
        $status = $model->status !== null ? LoanStatus::from($model->status) : null;

        return new Loan(
            userId: $model->user_id,
            amount: $model->amount,
            term: $model->term,
            status: $status,
            id: $model->id,
            createdAt: new DateTimeImmutable($model->created_at),
            updatedAt: new DateTimeImmutable($model->updated_at)
        );
    }

    public function toModel(Loan $entity): LoanModel
    {
        $model = new LoanModel();
        $model->id = $entity->getId();
        $model->user_id = $entity->getUserId();
        $model->amount = $entity->getAmount();
        $model->term = $entity->getTerm();
        $model->status = $entity->getStatus()?->value;
        $model->created_at = $entity->getCreatedAt()->format('Y-m-d H:i:s');
        $model->updated_at = $entity->getUpdatedAt()->format('Y-m-d H:i:s');

        return $model;
    }

    public function toDTO(Loan $entity): LoanDTO
    {
        return new LoanDTO(
            userId: $entity->getUserId(),
            amount: $entity->getAmount(),
            term: $entity->getTerm(),
            status: $entity->getStatus(),
            id: $entity->getId(),
            createdAt: $entity->getCreatedAt(),
            updatedAt: $entity->getUpdatedAt()
        );
    }

    public function updateModelFromEntity(Loan $entity, LoanModel $model): void
    {
        $model->user_id = $entity->getUserId();
        $model->amount = $entity->getAmount();
        $model->term = $entity->getTerm();
        $model->status = $entity->getStatus()?->value;
        $model->updated_at = $entity->getUpdatedAt()->format('Y-m-d H:i:s');
    }
}