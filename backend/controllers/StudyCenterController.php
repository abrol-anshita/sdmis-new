<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\StudyCenter;
use common\models\caching\ModelCache;
use backend\controllers\AdminController;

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
        $model = new \backend\models\ImportForm();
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
            $postData = Yii::$app->request->post();
            if ($model->load($postData) && $model->validate()) {
                $model->command_id = empty($model->command_id) ? 0 : $model->command_id;
                $model->is_disabled = empty($model->is_disabled) ? 0 : $model->is_disabled;
                if($model->save()){
                    $this->setSuccessMessage('Study center saved successfully.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
                }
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

    public function actionGetCourseMedium($courseCode, $studyCenterId = NULL) 
    {
        $selectedCourses = $selectedMediums = [];
        $params = [
            'resultCount' => 'all'
        ];
        $courseCodes = explode(',', $courseCode);
        $courseCodesCount = count($courseCodes);
        if($courseCodesCount > 1){
            $courseCode = NULL;
        }
        $mediums = \common\models\CourseMedium::getMediumDropdown($courseCode);
        if (!empty($studyCenterId)) {
            $selectedMediums = \common\models\StudyCenterMedium::findByStudyCenterId($studyCenterId, $params);
            if(!empty($selectedMediums)){
                $selectedMediums = \yii\helpers\ArrayHelper::getColumn($selectedMediums, 'study_medium_code');
            }
        }
        if (!empty($mediums)) {
            foreach ($mediums as $key => $medium) {
                if (in_array($key, $selectedMediums)) {
                    echo "<option value='" . $key . "' selected>" . $medium . "</option>";
                } else {
                    echo "<option value='" . $key . "'>" . $medium . "</option>";
                }
            }
        }
    }
    
    public function actionGetCourse($studyCenterId = NULL) 
    {
        if($studyCenterId == NULL){
            return;
        }
        
        $selectedCourses = $selectedCourses= [];
        $params = [
            'resultCount' => 'all'
        ];
        $courses = \common\models\Course::getCourseDropdown();
        if (!empty($studyCenterId)) {
            $selectedCourses = \common\models\StudyCenterCourse::findByStudyCenterId($studyCenterId, $params);
            if(!empty($selectedCourses)){
                $selectedCourses = \yii\helpers\ArrayHelper::getColumn($selectedCourses, 'course_code');
            }
        }
        if (!empty($courses)) {
            foreach ($courses as $key => $course) {
                if (in_array($key, $selectedCourses)) {
                    echo "<option value='" . $key . "' selected>" . $course . "</option>";
                } else {
                    echo "<option value='" . $key . "'>" . $course . "</option>";
                }
            }
        }
    }

}
