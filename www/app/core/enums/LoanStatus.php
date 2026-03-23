<?php

namespace app\core\enums;

enum LoanStatus: string
{
    case APPROVED = 'approved';
    case DECLINED = 'declined';
}