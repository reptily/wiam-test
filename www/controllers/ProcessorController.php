<?php

namespace app\controllers;

use app\core\repositories\LoanRepositoryInterface;
use app\infrastructure\requests\ProcessorRequest;
use app\infrastructure\responses\ErrorResponse;
use app\infrastructure\responses\SuccessResponse;
use app\jobs\SpawnProcessLoansJob;
use Exception;
use Yii;
use yii\rest\Controller;

class ProcessorController extends Controller
{
    public function actionIndex(LoanRepositoryInterface $loanRepository): ErrorResponse|SuccessResponse
    {
        $request = new ProcessorRequest();
        $request->load(Yii::$app->request->get(), '');

        if (!$request->validate()) {
            return new ErrorResponse(status: 400);
        }

        try {
            Yii::$app->queue->push(new SpawnProcessLoansJob($request->delay));

            return new SuccessResponse();
        } catch (Exception $exception) {
            Yii::error($exception);

            return new ErrorResponse(status: 500);
        }
    }
}