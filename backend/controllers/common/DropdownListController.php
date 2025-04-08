<?php

namespace backend\controllers\common;

use Yii;

/**
 * Description of DropdownListController
 * 
 * @author Nitish
 */
class DropdownListController extends \backend\controllers\AdminController
{
    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => ['get-subject'] // Restricts the filter to the 'get-subject' action.
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }
    
    public function actionGetSubject()
    {
        $courseCode = Yii::$app->request->post('courseCode');
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $subject = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true // Filters subjects where trade is null.
        ]);
        if (empty($subject)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('_dropdown', ['dropdownArr' => $subject, 'prompt' => 'Select Subject']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetAgniveerSubject()
    {
        $courseCode = Yii::$app->request->post('courseCode');
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($courseCode, [
            'isAgniveerSecAndSrSec' => true // get subjects where course is sercondary/senior secondary or subject is agniveer
        ]);
        if (empty($subject)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('_dropdown', ['dropdownArr' => $subject, 'prompt' => 'Select Subject']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetLabSubject()
    {
        $courseCode = Yii::$app->request->post('courseCode');
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true, // filters subjects where trade is null
            'isSecSrSecOnly' => true, // gets subjects from secondary/senior secondary courses
            'isPractical' => 1 // filter subjects that have practicals enabled
        ]);
        if (empty($subject)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('_dropdown', ['dropdownArr' => $subject, 'prompt' => 'Select Subject']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}
