<?php
namespace frontend\modules\admin\controllers;


use Yii;
use common\models\ExamCenter;
use common\models\search\ExamCenterSearch;
use common\models\caching\ModelCache;
use common\models\Permission;
use frontend\modules\admin\models\ExamCenterForm;
/**
 * Description of ExamCenterController
 *
 * @author Pawan
 */
class ExamCenterController extends AdminController
{

    public function actionIndex()
    {
        
    }

    public function actionCreate()
    {
        $model = new ExamCenterForm;
        $model->scenario = ExamCenterForm::SCENARIO_USER_INSERT;
        if (Yii::$app->request->isPost) {
            $model->created_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('create', ['model' => $model]);
    }
    
    public function actionCalendar()
    {
        $model = new \frontend\modules\admin\models\CalenderForm;
        return $this->render('calendar', ['model' => $model]);  
    }

    public function actionEdit()
    {
        
    }

    public function actionDelete()
    {
        
    }

}
