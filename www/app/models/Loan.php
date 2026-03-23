<?php

namespace app\models;

use app\core\DomainConstraints;
use app\core\enums\LoanStatus;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "loan".
 *
 * @property int $id
 * @property int $user_id
 * @property int $amount
 * @property int $term
 * @property string $created_at
 * @property string $updated_at
 */
class Loan extends ActiveRecord implements DomainConstraints
{
    public static function tableName(): string
    {
        return '{{%loan}}';
    }

    public function rules(): array
    {
        return [
            [[self::USER_ID, self::AMOUNT, self::TERM], 'required'],
            [[self::USER_ID, self::AMOUNT, self::TERM], 'integer'],
            [[self::STATUS], 'in', 'range' => [LoanStatus::APPROVED->value, LoanStatus::DECLINED->value], 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'amount' => 'Amount',
            'term' => 'Term',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function insert($runValidation = true, $attributes = null)
    {
        if ($this->id === null) {
            $attributes = $attributes ?? $this->attributes();
            $attributes = array_diff($attributes, ['id']);
        }
        return parent::insert($runValidation, $attributes);
    }

    public function getStatus(): ?LoanStatus
    {
        return $this->getAttribute('status') !== null
            ? LoanStatus::from($this->getAttribute('status'))
            : null;
    }

    public function setStatus(LoanStatus $enum): void
    {
        $this->setAttribute('status', $enum->value);
    }
}