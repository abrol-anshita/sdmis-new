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
        $searchModel = new \common\models\search\ExamCenterSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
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

    public function actionEdit($guid)
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid]);
        $model = new ExamCenterForm;
        $model->attributes = $examCenterModel;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        try {
            $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
            $examCenterModel->delete();
            $this->setSuccessMessage('Exam Center deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function __validateExamCenterModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = ExamCenter::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }

}
