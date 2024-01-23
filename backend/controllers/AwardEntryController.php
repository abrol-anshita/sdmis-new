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
use common\models\Regional;
use common\models\AuthItem;

class AwardEntryController extends AdminController
{
    public $regionalCode;
    
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasVerifierRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (!Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
//            if(!in_array($this->regionalCode, [Regional::REGION_CODE_RANCHI, Regional::REGION_CODE_GANDHINAGAR])){
//                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//            }
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new OndemandAwardSearch;
//        if (!empty($this->regionalCode) && $this->regionalCode == Regional::REGION_CODE_GANDHINAGAR) {
//            $searchModel->regional_code = Regional::REGION_CODE_RANCHI;
        $searchModel->regional_code = $this->regionalCode;
//        }
        $queryParams = \Yii::$app->request->queryParams;
        if(!empty($queryParams) && !empty($queryParams['OndemandAwardSearch'])){
            $queryArray = $queryParams['OndemandAwardSearch'];
            if(!empty($queryArray['regional_code']) && !empty($this->regionalCode) && $queryArray['regional_code'] == $this->regionalCode){
                throw new \components\exceptions\AppException('You can not view your own RC award data');
            }
        }
        
        $dataProvider = $searchModel->search($queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'regionalCode' => $this->regionalCode
        ]);
    }
    
    public function actionImport()
    {
        if (!Yii::$app->user->can(AuthItem::IMPORT_AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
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
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_SAVE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        if($guid !== NULL) {
            $model = OndemandAward::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new OndemandAward;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
            $model->exam_date = date('Y-m-d');
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Academic Year saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['award-entry/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        // if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_DELETE)) {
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
        // if (!Yii::$app->user->hasModulePermission(Permission::ACADEMIC_YEAR)) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_STATUS)) {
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
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new OndemandAwardMediaSearch;
        $dataProvider  = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('media-index', [
           'searchModel' => $searchModel,
           'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionAddMarks()
    {
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_ADD_MARKS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
        
            if (empty($postData['marks'])) {
                throw new \components\exceptions\AppException('Marks cannot be empty');
            }
            if ($postData['marks'] > 100) {
                throw new \components\exceptions\AppException('Marks cannot be greater than 100');
            }
            $params = [
                'marks' => $postData['marks'] == 'null' ? NULL : $postData['marks'],
                'guid' => $postData['guid'],
            ];
            
            $addMarks = \common\models\OndemandAward::addMarks($params);
            
            return \components\Helper::outputJsonResponse([
                'success' => 1
            ]);
        }
    }
    
    public function actionGetSubjectCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['courseCode'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $subject = \common\models\Subject::getSubjectDropdown($postData['courseCode'], [
            'onDemand' => \common\models\Subject::IS_ON_DEMAND_YES,
            'tradeIsNull' => true
        ]);
        if(empty($subject)){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        
        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $subject, 'selectOption' => 'Subject']);
        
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
        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $serials, 'selectOption' => 'Serial no.']);
        
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
    public function actionGetAwardEntryExport()
    {
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
                    $output .= '"' . date('d-m-Y', $record->modified_on) . '",';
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
        if (!Yii::$app->user->can(AuthItem::AWARD_ENTRY_PRINT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new OndemandAwardSearch;
        $regionalArr = [];
        $OndemandData = $model->search(\Yii::$app->request->queryParams, true);
        $records = $model->buildPrintData($OndemandData);
        $queryData = \Yii::$app->request->queryParams; 
        $ifMarks = $queryData['OndemandAwardSearch']['ifMarks'];
        
        return $this->renderPartial('@common/views/award-entry/_print', ['records' => $records, 'ifMarks'=> $ifMarks]);
    }
      
}
