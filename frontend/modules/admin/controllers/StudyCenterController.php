<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Permission;
use common\models\StudyCenter;
use common\models\caching\ModelCache;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of RegionalCenterController
 *
 * @author Ravi Sikarwar
 */
class StudyCenterController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\StudyCenterSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
       
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Import proccess
     * @return type
     */
    public function actionImport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $results = [];
        $model = new \frontend\modules\admin\models\ImportForm();
        if (Yii::$app->request->isPost) {
            if ($model->upload()) {
                $studyCenterWorker = new \common\components\workers\StudyCenterWorker($model->file);
                $results = $studyCenterWorker->import();
            }
        }
        return $this->render('import', [
                    'model' => $model,
                    'results' => $results
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ADD_COURSE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if ($guid !== NULL) {
            $model = $this->findByModel($guid);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new StudyCenter;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Course saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }
    
    public function findByModel($guid)
    {
        $model = StudyCenter::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Study center doesn't exists or deleted.");
        }
        return $model;
    }
    
    
    private function __validateStudyCenterModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = StudyCenter::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }

    public function actionGetCourse($code, $studyCenterCourseId = NULL) {
        $selectedCourses = [];
        $params = [
            'resultCount' => 'all'
        ];
        $courses = \common\models\Course::getNameByCode($code, $params);
        if (!empty($studyCenterCourseId)) {
            $selectedCourses = \common\models\StudyCenterCourse::getCourseByStudyCenterId($studyCenterId);
        }
        if (!empty($courses)) {
            foreach ($courses as $course) {
                if (in_array($course['code'], $selectedCourses)) {
                    echo "<option value='" . $course['code'] . "' selected>" . $course['name'] . "</option>";
                } else {
                    echo "<option value='" . $course['code'] . "'>" . $course['name'] . "</option>";
                }
            }
        }
    }

}
