<?php

namespace frontend\modules\admin\controllers;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AdminController
{
    public function actionIndex()
    {
       return $this->render('index.php');
    }
    public function actionDashboard()
    {
        $academicYearModel = \common\models\AcademicYear::findOne();
    }
}
