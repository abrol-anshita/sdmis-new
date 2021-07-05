<?php

namespace backend\controllers;

use Yii;

/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends common\StudentController
{
    public function actionGetMarksheet() {
        $digiLockerObj = \components\DigiLocker::getInstance();
        $digiLockerObj->init();
        $digiLockerObj->getDigiLockerDocument();
    }
}
