<?php

namespace app\infrastructure\requests;

use app\core\DomainConstraints;
use yii\base\Model;

class CreateLoanRequest extends Model implements DomainConstraints
{
    public $user_id;
    public $amount;
    public $term;

    public function rules(): array
    {
        return [
            [[self::USER_ID, self::AMOUNT, self::TERM], 'required'],
            [[self::USER_ID, self::AMOUNT, self::TERM], 'integer'],
            [[self::USER_ID], 'integer', 'min' => 1],
            [[self::AMOUNT], 'integer', 'min' => 1],
            [[self::TERM], 'integer', 'min' => 1],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            self::USER_ID => 'User ID',
            self::AMOUNT => 'Amount',
            self::TERM => 'Term',
        ];
    }
}