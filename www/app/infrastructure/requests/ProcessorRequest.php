<?php

namespace app\infrastructure\requests;

use yii\base\Model;

class ProcessorRequest extends Model
{
    public const DELAY = 'delay';

    public ?int $delay = null;

    public function rules(): array
    {
        return [
            [[self::DELAY], 'required'],
            [[self::DELAY], 'integer'],
            [[self::DELAY], 'integer', 'min' => 1],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            self::DELAY => 'Delay',
        ];
    }
}