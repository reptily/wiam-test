<?php

namespace app\infrastructure\responses;

use Yii;
use yii\web\Response;

class CreateLoanResponse
{
    public function __construct(
        public bool $result = true,
        public ?int $id = null,
        int $status = 201,
    ) {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $status;
    }
}