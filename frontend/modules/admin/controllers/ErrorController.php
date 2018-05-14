<?php

namespace frontend\modules\admin\controllers;

use Yii;
/**
 * Description of ErrorController
 *
 * @author Pawan Kumar
 */
class ErrorController extends AdminController
{
    public function actions()
    {
        return [
            'error' => ['class' => '\components\exceptions\ErrorAction'],
        ];
    }

}
