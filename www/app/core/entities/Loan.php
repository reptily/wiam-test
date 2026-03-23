<?php

namespace app\core\entities;

use app\core\enums\LoanStatus;
use DateTimeImmutable;

class Loan
{
    private ?int $id;
    private int $userId;
    private int $amount;
    private int $term;
    private ?LoanStatus $status;
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    public function __construct(
        int $userId,
        int $amount,
        int $term,
        ?LoanStatus $status = null,
        ?int $id = null,
        ?\DateTimeImmutable $createdAt = null,
        ?\DateTimeImmutable $updatedAt = null
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->amount = $amount;
        $this->term = $term;
        $this->status = $status;
        $this->createdAt = $createdAt ?? new DateTimeImmutable();
        $this->updatedAt = $updatedAt ?? new DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getTerm(): int
    {
        return $this->term;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getStatus(): ?LoanStatus
    {
        return $this->status;
    }

    public function setStatus(?LoanStatus $status): void
    {
        $this->status = $status;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function updateTimestamp(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}