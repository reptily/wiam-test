<?php

namespace app\infrastructure\responses;

use Yii;
use yii\web\Response;

class SuccessResponse
{
    public function __construct(
        public bool $result = true,
        int $status = 200,
    ) {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->statusCode = $status;
    }
}