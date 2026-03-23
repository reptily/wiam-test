<?php

namespace app\controllers;

use app\core\DomainConstraints;
use app\core\repositories\LoanRepositoryInterface;
use app\infrastructure\requests\CreateLoanRequest;
use app\infrastructure\responses\CreateLoanResponse;
use app\core\services\LoanService;
use app\infrastructure\responses\ErrorResponse;
use Yii;
use yii\rest\Controller;

class LoanController extends Controller
{
    public function actionCreate(
        LoanRepositoryInterface $loanRepository,
        LoanService $loanService,
    ): CreateLoanResponse|ErrorResponse {
        $request = new CreateLoanRequest();
        $request->load(Yii::$app->request->post(), '');

        if (!$request->validate()) {
            return new ErrorResponse(status: 400);
        }

        if ($loanRepository->hasApprovedLoans($request->{DomainConstraints::USER_ID})) {
            return new ErrorResponse(status: 400);
        }

        $loan = $loanService->createLoan(
            $request->{DomainConstraints::USER_ID},
            $request->{DomainConstraints::AMOUNT},
            $request->{DomainConstraints::TERM}
        );

        return new CreateLoanResponse(id: $loan->getId());
    }
}