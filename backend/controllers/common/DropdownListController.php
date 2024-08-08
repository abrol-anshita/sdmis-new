<?php

namespace backend\controllers\common;
use components\Security;

use Yii;

/**
 * Description of SubjectController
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
                'only' => ['get-subject']
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }
    
    public function actionGetSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }

        $enccourseCode = Yii::$app->request->post('courseCode');
        $courseCode = Security::cryptoAesDecrypt($enccourseCode, Yii::$app->params['hashKey']);
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true
        ]);
        if(empty($subject)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('_dropdown', ['dropdownArr' => $subject, 'prompt' => 'Select Subject']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetLabSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        $enccourseCode = Yii::$app->request->post('courseCode');
        $courseCode = Security::cryptoAesDecrypt($enccourseCode, Yii::$app->params['hashKey']);
        if (empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($courseCode, [
            'tradeIsNull' => true,
            'isSecSrSecOnly'=>TRUE,
            'isPractical'=> 1
        ]);
        if(empty($subject)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('_dropdown', ['dropdownArr' => $subject, 'prompt' => 'Select Subject']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}
