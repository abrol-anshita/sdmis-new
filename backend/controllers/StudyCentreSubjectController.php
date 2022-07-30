<?php

namespace backend\controllers;

use Yii;
use common\models\StudyCentreSubject;
use common\models\StudyCenter;
use backend\models\StudyCentreSubjectForm;
use common\models\caching\ModelCache;
use common\models\Permission;

/**
 * Description of StudyCentreSubjectController
 *
 * @author Jaspreet
 */
class StudyCentreSubjectController extends AdminController
{
    protected $studyCenterId = NULL;
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasStudyCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->studyCenterId = $userConnectionModel['study_center_id'];

        return parent::beforeAction($action);
    }

    /**
     * Lists all StudyCentreSubject models.
     * @return mixed
     */
    
    
    public function actionStudyCentreSubjectSave()
    {
        $studyCenterModel = StudyCenter::findById($this->studyCenterId);

        if ($studyCenterModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $studyCenterSubjectModel = StudyCentreSubject::findById($this->studyCenterId);
        if(!empty($studyCenterSubjectModel)){

        }

        $model = new StudyCentreSubjectForm;
        $model->study_center_id = $this->studyCenterId;
        
        if (Yii::$app->request->isPost) {
           
            $postData = Yii::$app->request->post();

            $model->created_by = Yii::$app->user->id;
            
            if ($model->load($postData) && $model->validate()) {
                if($model->save(false)){
                    
                    $this->setSuccessMessage('Data saved successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['study-centre-subject-save']));
                }
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('study-centre-subject-save', 
        [
            'model' => $model,
            
        ]);
    }

}
