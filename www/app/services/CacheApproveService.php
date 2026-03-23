<?php

namespace app\services;

use Yii;

class CacheApproveService
{
    private const PREFIX_TAG = 'user_count_approved:';

    public function hasApproved(int $userId): bool
    {
        return (bool) Yii::$app->redis->get(self::PREFIX_TAG . $userId);
    }

    public function setApproved(int $userId): void
    {
        Yii::$app->redis->incr(self::PREFIX_TAG . $userId);
    }
}