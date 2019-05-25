<?php

namespace result\controllers;

use Yii;
use result\models\ResultStats;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AdminController
{

    protected $adminLayout = TRUE;

    public function actionIndex()
    {
        
        $publicExam = ResultStats::getRecentlyUploadedStats(ResultStats::EXAM_TYPE_PUBLIC);
       
        return $this->render('index', [
                    'publicExam' => $publicExam,
                   
        ]);
    }

    public function actionPublicExamResult()
    {
        return $this->render('publicexam-result');
    }

    public function actionOnDemandResult()
    {
        return $this->render('ondemand-result');
    }

}
