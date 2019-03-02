<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\common;

use Yii;

/**
 * Description of ApiController
 *
 * @author Pawan Kumar
 */
class ApiController extends \backend\controllers\AdminController
{
   public function actionGetStudyCenter()
    {
        $params = [];
        $regionalCode = Yii::$app->request->post('regionalCenterCode');
        if (!empty($regionalCode)) {
            $params['regionalCenterCode'] = $regionalCode;
        }

        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown($params);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $studyCenters, 'prompt' => 'Select Study Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionGetSubject()
    {
        $params = [];
        $courseCode = Yii::$app->request->post('courseCode');
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode);
        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $subjects, 'prompt' => 'Select Subject']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

}
