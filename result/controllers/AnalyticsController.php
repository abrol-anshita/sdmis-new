<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

use Yii;
use common\models\ResultStats;
/**
 * Description of AnalyticsController
 *
 * @author Pawan
 */
class AnalyticsController extends AdminController
{

    protected $adminLayout = true;

    public function actionIndex()
    {
        $publicExam = \common\models\ResultStats::getRecentlyUploadedStats(ResultStats::EXAM_TYPE_PUBLIC);
        $onDemandExam = \common\models\ResultStats::getRecentlyUploadedStats(ResultStats::EXAM_TYPE_ONDEMAND);

        return $this->render('index', [
                    'publicExam' => $publicExam,
                    'onDemandExam' => $onDemandExam
        ]);
    }

}
