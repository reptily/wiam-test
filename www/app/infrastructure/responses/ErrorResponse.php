<?php

namespace app\infrastructure\responses;

use Yii;
use yii\web\Response;

class ErrorResponse
{
    public function __construct(
        public bool $result = false,
        int $status = 400,
    ) {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $status;
    }
}