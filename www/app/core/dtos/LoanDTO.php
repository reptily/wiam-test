<?php

namespace app\core\dtos;

use app\core\Enums\LoanStatus;

class LoanDTO
{
    public function __construct(
        public int $userId,
        public int $amount,
        public int $term,
        public ?LoanStatus $status = null,
        public ?int $id = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $updatedAt = null,
    ) {
    }
}