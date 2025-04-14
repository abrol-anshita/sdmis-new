<?php

namespace backend\controllers;

use Yii;
use common\models\AcademicYear;
use common\models\caching\ModelCache;
use common\models\search\OndemandAwardSearch;
use common\models\search\OndemandAwardMediaSearch;
use common\models\OndemandAward;
use common\models\AuthItem;

class AwardEntryController extends AdminController
{
    public $regionalCode;
    
    public function beforeAction($action)
    {
        // check if user has permission to access award entry module 
        if (!Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        // check if user has Maker or Verifier role 
        // if so then get the regional code from user connection table
        if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        // check if user has permission to view award entry
        $this->checkPermission(AuthItem::AWARD_ENTRY_VIEW);

        $searchModel = new OndemandAwardSearch;
        $searchModel->regional_code = $this->regionalCode;
        
        $queryParams = \Yii::$app->request->queryParams;
        if(!empty($queryParams) && !empty($queryParams['OndemandAwardSearch'])){
            $queryArray = $queryParams['OndemandAwardSearch'];
            // if user searches for their own regional code then prevent access with an error message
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
        // check if user has permission to import award entry
        $this->checkPermission(AuthItem::IMPORT_AWARD_ENTRY);
        
        ini_set("memory_limit", "-1"); // set memory limit to maximum available
        set_time_limit(0); // setting time limit to infinite
        
        // check if user has Admin or Sub Admin role
        // if not then throw an exception
        // only Admin & Sub Admin are being allowed to import award entry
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
        // check if user has permission to save award entry
        $this->checkPermission(AuthItem::AWARD_ENTRY_SAVE);

        // new model instance
        $model = new OndemandAward;
        $model->created_by = Yii::$app->user->id; // set created by user id
        $model->exam_date = date('Y-m-d'); // setting exam date to current date by default on Ondemand award entry Creation

        // if guid is not null then find the model by guid
        if($guid !== NULL) {
            $model = OndemandAward::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            // if model is not found then throw an exception
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
        }     
        $model->modified_by = Yii::$app->user->id;
        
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

    // NOTE :: This function is not being used anywhere in the codebase ( searched 14-04-2025 )
    public function actionDelete($guid)
    {
        // check if user has permission to delete award entry
        $this->checkPermission(AuthItem::AWARD_ENTRY_DELETE);

        // get the model by guid
        $model = AcademicYear::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        // throwing exception if model is not found
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Award Entry!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            if($model->save(TRUE, ['is_deleted', 'modified_by'])){
                $this->setSuccessMessage('Award Entry deleted successfully.');
            } else {
                $this->setErrorMessage('Opos! Award Entry could not be deleted.');
            }
            
            return $this->redirect(\yii\helpers\Url::toRoute(['award-entry/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    // NOTE :: This function is not being used anywhere in the codebase ( searched 14-04-2025 )
    public function actionStatus($guid)
    {
        $this->checkPermission(AuthItem::AWARD_ENTRY_STATUS);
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
    
    // NOTE :: This function is not being used anywhere in the codebase ( searched 14-04-2025 )
    public function actionMediaIndex()
    {
        $this->checkPermission(AuthItem::AWARD_ENTRY_VIEW);
        $searchModel = new OndemandAwardMediaSearch;
        $dataProvider  = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('media-index', [
           'searchModel' => $searchModel,
           'dataProvider' => $dataProvider
        ]);
    }
    
    // to add marks to the award entry
    public function actionAddMarks()
    {
        $this->checkPermission(AuthItem::AWARD_ENTRY_ADD_MARKS);

        // only process if request is ajax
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
            if ($addMarks === false) {
                throw new \components\exceptions\AppException('Opps! Marks could not be added');
            }
            
            return \components\Helper::outputJsonResponse([
                'success' => 1
            ]);
        }
    }
    
    // used to get subject by course code selected on award entry search page
    public function actionGetSubjectCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['courseCode'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        return $this->getDropdown('subject', $postData);
    }
    
    // used to get serial code by subject code selected on award entry search page
    public function actionGetSerialCode()
    {
        $postData = Yii::$app->request->post();
        if(empty($postData['subjectCode'])){
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        return $this->getDropdown('serial', $postData, 'Serial no.');
    }
    
    // used on award entry search page
    public function actionGetAwardEntryExport()
    {
        $this->checkPermission(AuthItem::AWARD_ENTRY_EXPORT);
        try {
            $model = new OndemandAwardSearch;
            
            $OndemandData = $model->search(\Yii::$app->request->queryParams);
            $model->load(\Yii::$app->request->queryParams);

            if(!in_array($model->marks_type, [OndemandAward::THEORY_MARKS, OndemandAward::PRACTICAL_MARKS])){
                throw new \components\exceptions\AppException('Invalid Marks Type!');
            }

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
    
    // used on award entry search page
    public function actionAwardEntryPrint()
    {
        $this->checkPermission(AuthItem::AWARD_ENTRY_PRINT);

        $model = new OndemandAwardSearch;
        $OndemandData = $model->search(\Yii::$app->request->queryParams, true);
        $records = $model->buildPrintData($OndemandData);

        $queryData = \Yii::$app->request->queryParams; 
        $ifMarks = $queryData['OndemandAwardSearch']['ifMarks'];
        
        return $this->renderPartial('@common/views/award-entry/_print', ['records' => $records, 'ifMarks'=> $ifMarks]);
    }
    
    protected function getDropdown($type, $params, $selectOptionText = null)
    {
        $data = [];
        if ($type == 'subject') {
            $data = \common\models\Subject::getSubjectDropdown($params['courseCode'], [
                'onDemand' => \common\models\Subject::IS_ON_DEMAND_YES,
                'tradeIsNull' => true
            ]);
        } elseif ($type == 'serial') {
            $data = \common\models\OndemandAward::getSerialDropdown($params);
        }
        $selectOptionText = ucfirst( empty($selectOptionText) ? $type : $selectOptionText );

        if (empty($data)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

        $template = $this->renderAjax('partials/_drop-down.php', ['records' => $data, 'selectOption' => $selectOptionText]);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
      
}
