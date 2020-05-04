<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\AcademicYear;
use common\models\caching\ModelCache;
use common\models\Stream;
use common\models\Course;
use common\models\search\OndemandAwardSearch;
use common\models\search\OndemandAwardMediaSearch;
use common\models\OndemandAward;

class AwardEntryController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new OndemandAwardSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionImport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\UploadAwardForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('File uploaded successfully.');
                return $this->refresh();
            }
        }

        return $this->render('import', [
            'model' => $model
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if($guid !== NULL) {
            $model = AcademicYear::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
            $code = $model->code;
            $model->from_date = date('d-m-Y', strtotime($model->from_date));
            $model->to_date = date('d-m-Y', strtotime($model->to_date));
        }
        else {
            $model = new AcademicYear;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['AcademicYear']['code'] = $code;
                $postParms['AcademicYear']['from_date'] = date('Y-m-d', strtotime($postParms['AcademicYear']['from_date']));
                $postParms['AcademicYear']['to_date'] = date('Y-m-d', strtotime($postParms['AcademicYear']['to_date']));
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Academic Year saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['academic-year/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = AcademicYear::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Academic Year!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Academic Year deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['academic-year/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = AcademicYear::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Academic Year!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionMediaIndex()
    {
        $searchModel = new OndemandAwardMediaSearch;
        $dataProvider  = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('media-index', [
           'searchModel' => $searchModel,
           'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionAddMarks()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
        
            if (empty($postData['marks'])) {
                    throw new \components\exceptions\AppException('Marks cannot be empty');
            }
            print_r($postData);
            $params = [
                'marks' => $postData['marks'],
                'guid' => $postData['guid'],
                'practical_marks' => $postData['practical_marks']
            ];
            
            $addMarks = \common\models\OndemandAward::addMarks($params);
                
                
        }
        
    }
    
    public function actionGetSubjectCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['courseCode'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($postData['courseCode']);
        if(empty($subject)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $subject]);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionGetSerialCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['subjectCode'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $serials = \common\models\OndemandAward::getSerialDropdown($postData);
        if(empty($serials)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $serials]);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionGetAwardEntryExport()
    {
        try {
            $model = new OndemandAwardSearch;
            
            $OndemandData = $model->search(\Yii::$app->request->queryParams);
            $model->load(\Yii::$app->request->queryParams);
            //print_r($model); die;
            if($model->marks_type == OndemandAward::THEORY_MARKS){
                $mType = 'marks';
                $maxMarks = 100;
                $minMarks = 33;
            }
            if($model->marks_type == OndemandAward::PRACTICAL_MARKS){
                $mType = 'practical_marks';
                $maxMarks = 20;
                $minMarks = 7;
            }
            
            
            $filename = "award_entry_export" . time() . '.csv';
            $headerFields = OndemandAward::getawardEntryHeader();
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($OndemandData)) {
                $ondemandModel = $OndemandData->getModels();
                        
                foreach ($ondemandModel as $record) {
                    $output .= '"' . $record->regional_code.'-'.$record->regionalCode->name . '",';
                    $output .= '"",';
                    $output .= '"' . $record->sheet_serial_no . '",';
                    $output .= '"' . $record->subject_code.'-'.$record->subjectCode->name . '",';
                    $output .= '"",';
                    $output .= '"",';
                    $output .= '"",';
                    $output .= '"'. $maxMarks .'",';
                    $output .= '"'. $minMarks .'",';
                    $output .= '"' . $record->{$mType} . '",';
                    $output .= '"' . $record->fictitious_rollno . '",';
                    $output .= '"",';
                    $output .= '"' . date('d-m-Y', strtotime($record->modified_on)) . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionAwardEntryPrint()
    {
            $model = new OndemandAwardSearch;
            
            $OndemandData = $model->search(\Yii::$app->request->queryParams);
            $model->load(\Yii::$app->request->queryParams);
            
            if(empty($model->regional_code)){
                throw new \components\exceptions\AppException('Regional code cannot be empty');
            }
            $region = \common\models\Regional::findByCode($model->regional_code, ['selectCols' => 'name']);
            
            if(empty($model->subject_code)){
                throw new \components\exceptions\AppException('Subject code cannot be empty');
            }
            $subject = \common\models\Subject::findByCode($model->subject_code, ['selectCols' => 'name']);
            $params = [
                'regionalCode' => $model->regional_code. '-' .$region['name'],
                'subjectCode' => $model->subject_code.'-'.$subject['name'],
                'serial' => $model->sheet_serial_no
            ];
            
            
            //print_r($model); die;
//            if($model->marks_type == OndemandAward::THEORY_MARKS){
//                $mType = 'marks';
//                $maxMarks = 100;
//                $minMarks = 33;
//            }
//            if($model->marks_type == OndemandAward::PRACTICAL_MARKS){
//                $mType = 'practical_marks';
//                $maxMarks = 20;
//                $minMarks = 7;
//            }

            if (!empty($OndemandData)) {
                $ondemandModel = $OndemandData->getModels();
                
            }

        
        return $this->renderPartial('@common/views/receipt/award-entry-print', ['ondemandModel' => $ondemandModel, 'params' => $params]);
    }
      
}
