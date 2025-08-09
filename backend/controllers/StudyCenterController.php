<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\StudyCenter;
use common\models\caching\ModelCache;
use backend\controllers\AdminController;
use common\models\OtherFee;
use common\models\OtherFeeDetail;
use common\models\StudyCenterNotification;
use components\Security;
use Exception;
use common\models\AuthItem;
use common\models\StudyCenterStatus;
use yii\web\UploadedFile;

/**
 * Description of RegionalCenterController
 *
 * @author Ravi Sikarwar
 */
class StudyCenterController extends AdminController
{

    protected $regionalCode = NULL;
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRegionalCenterRole()){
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
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\StudyCenterSearch;
        $searchModel->regional_center_code = $this->regionalCode;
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
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::IMPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        // if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_EDIT)) {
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
        $model->accreditation_date = date('d-m-Y', strtotime($model->accreditation_date));
        $model->accreditation_expiry_date = date('d-m-Y', strtotime($model->accreditation_expiry_date));
        if (Yii::$app->request->isPost) {
            $model->school = $model->name;
            $postData = Yii::$app->request->post();
            if ($model->load($postData) && $model->validate()) {
                // $transaction = Yii::$app->db->beginTransaction();
                try {
                    $model->command_id = empty($model->command_id) ? 0 : $model->command_id;
                    $model->is_disabled = empty($model->is_disabled) ? 0 : $model->is_disabled;
                    $model->study_center_type = empty($model->study_center_type) ? 0 : $model->study_center_type;
                    $model->accreditation_date = date('Y-m-d', strtotime($model->accreditation_date));
                    $model->accreditation_expiry_date = date('Y-m-d', strtotime($model->accreditation_expiry_date));
                    if($model->save()){
                        ($this->__saveUser($model));
                        $this->setSuccessMessage('Study center saved successfully.');
                        return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
                    }
                    // $transaction->commit();
                } catch (Exception $e) {
                    // $transaction->rollBack();
                    echo $e->getMessage();
                    throw new \components\exceptions\AppException($e->getMessage());
                }
                
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionSaveGeoBlock($guid = null)
    {
        // if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_EDIT)) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if ($guid === null) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Invalid study center GUID.'));
        }

        $model = $this->findByModel($guid);
        $model->modified_by = Yii::$app->user->id;

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            $model->setScenario(StudyCenter::SCENARIO_SAVE_GEO_BLOCK);

            if (isset($postData['geo_block_code'])) {
                $model->geo_block_code = $postData['geo_block_code'];

                if ($model->save(false)) {
                    $this->setSuccessMessage('Geo Block updated successfully.');
                    return $this->redirect(['home/index']);
                } else {
                    $this->setErrorMessage('Failed to update Geo Block.');
                }
            } else {
                $this->setErrorMessage('Geo Block code not provided.');
            }
            return $this->redirect(['home/index']);
        }
    }
 
    /**
     * save user
     * @param type $studyCenter
     * @return boolean
     */
    private function __saveUser($studyCenter)
    {
        try {
            $userConnectionExist = \common\models\UserConnection::find()
                ->where(['study_center_id' => $studyCenter->id])
                ->asArray()
                ->one();

            if (!empty($userConnectionExist)) {
                return false;
            }
                
            $prefix = 'AI';
            if($studyCenter->category == StudyCenter::CATEGORY_OBE)
            {
                $prefix = 'AA';
            }
            else if($studyCenter->category == StudyCenter::CATEGORY_VOCATIONAL)
            {
                $prefix = 'AVI';
            }
            // $model = new \frontend\modules\admin\models\UserForm;
            $model = new \backend\models\UserForm;
            $model->username = $prefix . $studyCenter->code;
            $model->firstname = (!empty($studyCenter->name)) ? $studyCenter->name : 'N/A';
            $model->lastname = 'N/A';
            $model->email = $studyCenter->email;
            $model->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
            $model->password = ucfirst(strtolower($prefix)) . $studyCenter->id . '@2019';
            $model->verifypassword = $model->password;
            // $model->role_id = \common\models\Role::ROLE_STUDYCENTER;
            $model->role_id = [\common\models\AuthItem::ROLE_STUDYCENTER];
            $model->study_center_id = $studyCenter->id;

            if ($model->validate() && $model->save()) {
                Yii::$app->email->sendStudyCenterRegistrationSuccessEmail($model);
                return true;
            }
            return false;
        } catch (Exception $e) {
            echo $e->getMessage();
            return false;
        }
        
    }

    public function findByModel($guid)
    {
        $model = StudyCenter::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Study center doesn't exists or deleted.");
        }
        $this->__validateAccess($model);
        return $model;
    }

    private function __validateAccess($model)
    {
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()) {
            return true;
        }
        
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code']) || $model->regional_center_code != $userConnection['regional_code']) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
        return true;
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
        $courses = \common\models\Course::getAllCourseDropdown();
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
    
    public function actionDelete($guid)
    {
//        if (!Yii::$app->user->can(Permission::STUDY_CENTER)) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        $model = StudyCenter::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new  \components\exceptions\AppException("Invalid Study Center!");
        }

        $this->__validateAccess($model);
         
        $result1 = \common\models\StudyCenterSeat::checkStudyCenterDeleteEligibility($model->id, \common\models\Stream::STREAM_1CODE);
        $result2 = \common\models\StudyCenterSeat::checkStudyCenterDeleteEligibility($model->id, \common\models\Stream::STREAM_2CODE);
            
        if($result1 && $result2){
            try {
              $model->is_deleted = ModelCache::IS_DELETED_YES;
              $model->modified_by = Yii::$app->user->id;
              $model->save(TRUE, ['is_deleted', 'modified_by']);
              $this->setSuccessMessage('Study Center deleted successfully.');
              return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
            }
            catch (\Exception $ex) {
                throw new  \components\exceptions\AppException($ex->getMessage());
            }  
        }else{
            $this->setSuccessMessage("Study Center can't be deleted due to associated data.");
            return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
        }
    }
    
    public function actionStatus()
    {
//        if (!Yii::$app->user->can(Permission::STUDY_CENTER)) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $comments = Yii::$app->request->post('message');
        // if (empty($comments)) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }
        
        $status = Yii::$app->request->post('sc_status');
        $reason = Yii::$app->request->post('sc_reason');
        
        try {
           
            $model = StudyCenter::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new  \components\exceptions\AppException("Invalid Study Center!");
            }
            $this->__validateAccess($model);
            $result1 = \common\models\StudyCenterSeat::changeStatus($model->id, \common\models\Stream::STREAM_1CODE, $model->is_active, $status);
            $result2 = \common\models\StudyCenterSeat::changeStatus($model->id, \common\models\Stream::STREAM_2CODE, $model->is_active, $status);
            
            if($result1 && $result2){
                //$status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
                $model->is_active = $status;
                $model ->status_reason_id = $reason;
                $model->save(TRUE, ['is_active','status_reason_id']);
                $log = new \common\models\StudyCenterLog;
                $log->comments = $comments;
                $log->status = $status;
                $log->study_center_id = $model->id;
                $log->created_by = Yii::$app->user->id;
                $log->save();
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            
            if(!$result1){
                 return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request.");
        }
    }

    public function actionStatusChangeRequest()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_UPDATE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $comments = Yii::$app->request->post('message');
        if (empty($comments)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $model = new \backend\models\StudyCenterStatusForm();
        $model->load(Yii::$app->request->post());
        // print_r(Yii::$app->request->post('supporting_document')); die;

        $file = UploadedFile::getInstance($model, 'supporting_document');
        $mediaId = $model->uploadFile($file)['orig'];
        $status = Yii::$app->request->post('sc_status');
        $reason = Yii::$app->request->post('sc_reason');
        
        try {
           
            $model = StudyCenter::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($model === NULL) {
                throw new  \components\exceptions\AppException("Invalid Study Center!");
            }
            $this->__validateAccess($model);
            $request = new StudyCenterStatus();
            $request->comments = $comments;
            $request->study_center_id = $model->id;
            $request->status = $status;
            $request->status_reason_id = $reason;
            $request->media_id = $mediaId;
            $request->created_by = Yii::$app->user->id;
            $request->is_approved = 0;
            $result =$request->save();
            
            if(!$result){
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            $model->status_update_inprocess = 1;
            $studyCenterColumns = ['status_update_inprocess'];
            if (!$model->save(TRUE, $studyCenterColumns)) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request." . $ex->getMessage());
        }
    }

    public function actionStatusUpdateRequestSummary()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_UPDATE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\StudyCenterStatusSearch();
        $searchModel->regional_center_code = $this->regionalCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('status-update-request-summary', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionViewStatusUpdateRequest($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_UPDATE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $statusUpdateRequestModel = StudyCenterStatus::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        // print_r($statusUpdateRequestModel);die;
        return $this->render('view-status-update-request', [
            'model' => $statusUpdateRequestModel,
        ]);
    }

    public function actionConfirmStatusUpdateRequest()
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_UPDATE_REQUEST_CONFIRM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $comments = Yii::$app->request->post('message');
        if (empty($comments)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $action = Yii::$app->request->post('action');
        
        try {
           
            $requestModel = StudyCenterStatus::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($requestModel === NULL) {
                throw new  \components\exceptions\AppException("Invalid Study Center Request!");
            }

            $model = StudyCenter::findById($requestModel->study_center_id, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new  \components\exceptions\AppException("Invalid Study Center!");
            }
            $this->__validateAccess($model);

            $studyCenterColumns = [];

            if ($action == StudyCenterStatus::REQUEST_APPROVED) {
                
                $result1 = \common\models\StudyCenterSeat::changeStatus($model->id, \common\models\Stream::STREAM_1CODE, $model->is_active, $requestModel->status);
                $result2 = \common\models\StudyCenterSeat::changeStatus($model->id, \common\models\Stream::STREAM_2CODE, $model->is_active, $requestModel->status);
                
                if($result1 && $result2){
                    //$status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
                    $model->is_active = $requestModel->status;
                    $model ->status_reason_id = $requestModel->status_reason_id;
                    $studyCenterColumns = ['is_active','status_reason_id'];
                    //log
                    $log = new \common\models\StudyCenterLog;
                    $log->comments = $comments;
                    $log->status = $requestModel->status;
                    $log->study_center_id = $model->id;
                    $log->created_by = Yii::$app->user->id;
                    $log->save();
                }
                if(!$result1){
                    return \components\Helper::outputJsonResponse(['success' => 0]);
                }
            }

            $model->status_update_inprocess = 0;
            $studyCenterColumns[] = 'status_update_inprocess';
            if (!$model->save(TRUE, $studyCenterColumns)) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            //update requestModel
            $requestModel->is_approved = $action;
            $requestModel->modified_by = Yii::$app->user->id;
            $requestModel->save();
            
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request." . $ex->getMessage());
        }
    }
    
    public function actionFutureStatus()
    {
//        if (!Yii::$app->user->can(Permission::STUDY_CENTER)) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::FUTURE_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        try {
            $model = StudyCenter::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new  \components\exceptions\AppException("Invalid Study Center!");
            }
            $this->__validateAccess($model);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $activeBlock = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
            $activeAcademicYear = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
            $studyCenter['streamCode'] = \common\models\Stream::STREAM_1CODE;
            $studyCenter['studyCenterId'] = $model->id;
            $studyCenter['activeBlock'] = $activeBlock;
            $studyCenter['activeAcademicYear'] = $activeAcademicYear;
            $studyCenter['status'] = $status;
            $result1 = \common\models\StudyCenterSeat::changeAllStatus($studyCenter, false);
            
            $activeBlock = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_2CODE);
            $studyCenter['streamCode'] = \common\models\Stream::STREAM_2CODE;
            $studyCenter['activeBlock'] = $activeBlock;
            $result2 = \common\models\StudyCenterSeat::changeAllStatus($studyCenter, false);
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);
            return \components\Helper::outputJsonResponse(['success' => 1]);
            
        }
        catch (\Exception $ex) {
            throw new  \components\exceptions\AppException("Invalid request.");
        }
    }
    
    public function actionShiftStudents($studyCenter = null){
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::SHIFT_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\StudyCenterShiftSearch;
        if(isset($studyCenter) && !empty($studyCenter)){
            $model = StudyCenter::findByGuid($studyCenter, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $searchModel->study_center_id = $model->id;
        }
                
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('shift_students', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionUpdateStudyCenter(){
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::UPDATE_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['newStudyCenter']) || empty($postParams['newStudyCenter'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        
        if (!isset($postParams['oldStudyCenter']) || empty($postParams['oldStudyCenter'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $studyCenterModel = \common\models\StudyCenter::findById($postParams['newStudyCenter']);
        $messages = [];
        foreach ($postParams['students'] as $studentId) {
            
            $studentModel =  \common\models\Student::findById($studentId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($studentModel == NULL) {
                $messages[] = "Student ID -$studentId doesn't exist.";
                continue;
            }
            
            if($studentModel->study_center_id != $postParams['oldStudyCenter']){
                $messages[] = "Student ID -$studentId old study center mismatch";
                continue;
            }
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {
                $streamCode = $studentModel->stream_code;
                $blockCode = $studentModel->block_code;
                $academicYear = $studentModel->academic_year_code;
                
                $studentModel->regional_code = $studyCenterModel['regional_center_code'];
                $studentModel->study_center_id = $postParams['newStudyCenter'];
                $studentModel->save();
                
                if($streamCode == \common\models\Stream::STREAM_1CODE){
                   //Update Old Study Center
                    \common\models\StudyCenterSeat::updateAll([
                        'seats_consumed' => new \yii\db\Expression('seats_consumed-1'),
                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYear', [
                        ':studyCenterId' => $postParams['oldStudyCenter'],
                        ':streamCode' => $streamCode,
                        ':blockCode' => $blockCode,
                        ':academicYear' => $academicYear
                    ]);

                     // Update New Study Center
                     \common\models\StudyCenterSeat::updateAll([
                        'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                        'preference1' => new \yii\db\Expression('preference1-1')
                            ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYear', [
                        ':studyCenterId' => $postParams['newStudyCenter'],
                        ':streamCode' => $streamCode,
                        ':blockCode' => $blockCode,
                        ':academicYear' => $academicYear
                    ]); 
                }
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student :- $studentModel->name raised error:-" . $ex->getMessage();
                continue;
            } 
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }
    
    public function actionView($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = StudyCenter::findByGuid($guid);
        $this->__validateAccess($model);
        $searchModel = new \common\models\search\StudyCenterStatusActivitySearch;
        $searchModel->study_center_id = $model['id'];
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('view.php', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'model' => $model
        ]);
    }
    
    public function actionChangePassword($guid)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::CHANGE_PASSWORD_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $studyCenter = $this->findByModel($guid);
        if (empty($studyCenter)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        
        $userConnectionModel = \common\models\UserConnection::findByStudyCenterId($studyCenter->id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if (empty($userConnectionModel)) {
             throw new \components\exceptions\AppException("Oops! You trying to access user model doesn't exist.");
        }
        
        $userModel = \common\models\User::findById( $userConnectionModel->user_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($userModel === NULL) {
            throw new \components\exceptions\AppException("Oops! You trying to access user model doesn't exist.");
        }
        
        $model = new \backend\models\StudyCenterChangePassword();
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate()) {
                $userModel->setPassword($model->new_password);
                if($userModel->save()){
                    Yii::$app->session->setFlash('success', 'Password has been changed successfully.');
                }else{
                    Yii::$app->session->setFlash('error', \yii\helpers\Html::errorSummary($model, ['header' => '']));
                }
              
                return $this->redirect(['index']);
            }
        }
        return $this->render('change_password', [
                    'model' => $model,
                    'guid' => $guid
        ]);
    }
    
    /**
     * generate pending users
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCreateUser()
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        // }
        if (!Yii::$app->user->can(AuthItem::CREATE_USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new \backend\models\StudyCenterUser;

        $params = $errors = $users = [];
        $successRecords = $failedRecords = 0;
        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('StudyCenterUser');

            if (!empty($post['regional_center_code'])) {
                $params['regionalCenterCode'] = $post['regional_center_code'];
            }

            $studyCenters = StudyCenter::getPendingUserStudyCenter($params);
            try {
                foreach ($studyCenters as $key => $studyCenter) {

                    $userConnectionExist = \common\models\UserConnection::findByStudyCenterId($studyCenter['id'], $params);
                    if (!empty($userConnectionExist)) {
                        continue;
                    }

                    // $userModel = new \frontend\modules\admin\models\UserForm;
                    $userModel = new \backend\models\UserForm;
                    $userModel->username = strtolower($post['user_prefix'] . $studyCenter['code']);
                    $userModel->firstname = (!empty($studyCenter['name'])) ? $studyCenter['name'] : 'N/A';
                    $userModel->lastname = 'N/A';
                    $userModel->email = ($this->_validEmail($studyCenter['email'])) ? $studyCenter['email'] : 'ai' . strtolower($studyCenter['code']) . '@nios.ac.in';
                    $userModel->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
                    $userModel->password = ucfirst(strtolower($post['user_prefix'])) . $studyCenter['id'] . $post['password_postfix']. '@' . date('Y');
                    $userModel->verifypassword = $userModel->password;
                    // $userModel->role_id = \common\models\Role::ROLE_STUDYCENTER;
                    $userModel->role_id = [AuthItem::ROLE_STUDYCENTER];
                    $userModel->study_center_id = $studyCenter['id'];

                    if ($userModel->validate() && $userModel->save()) {
                        $successRecords++;
                        $users[] = [
                            'username' => $userModel->username,
                            'password' => $userModel->password
                        ];
                    }
                    else {
                        $errors[] = 'CODE--' . $studyCenter['code'] . '--' . \components\Helper::convertModelErrorsToString($userModel->getErrors());
                        $failedRecords++;
                    }
                    
                }

            }
            catch (\Exception $ex) {
                $errors[] = "Error raise during saving due to following reason : {$ex->getMessage()}.";
                $failedRecords++;
            }
            
            Yii::$app->session->set('generatedUserList', $users);
            return $this->render('create-user', [
                        'model' => $model,
                        'results' => [
                            'errors' => $errors,
                            'failedRecords' => $failedRecords,
                            'successRecords' => $successRecords
                        ]
            ]);
        }

        return $this->render('create-user', [
                    'model' => $model
        ]);
    }
    
    /**
     * check valid email
     * @param type $email
     * @return type
     */
    private function _validEmail($email)
    {
        return (!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $email)) ? FALSE : TRUE;
    }
    
    /**
     * download generated user
     * @throws \components\exceptions\AppException
     */
    public function actionGeneratedUserExport()
    {

        try {
            $userList = Yii::$app->session->get('generatedUserList');
            $filename = "generated_user_" . time() . '.csv';
            $headerFields = ['Sr.No', 'Username', 'Password'];
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($userList)) {
                foreach ($userList as $key => $user) {
                    $output .= '"' . ($key + 1) . '",';
                    $output .= '"' . $user['username'] . '",';
                    $output .= '"' . $user['password'] . '",';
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
    
    public function actionShortFee($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SHORT_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studyCenterModel = $this->findByModel($guid);
        
        $model = new \backend\models\StudyCenterShortFee;
        $model->study_center_id = $studyCenterModel->id;
        
        $otherFeeModel = OtherFee::findByReferenceId($studyCenterModel->id, [
                    'payStatus' => OtherFee::STATUS_UNPAID,
                    'module' => OtherFee::MODULE_SHORT_FEE
        ]);
        
        if(!empty($otherFeeModel)){
            $model->amount = ($otherFeeModel['total_fee'] - OtherFeeDetail::ONLINE_FEES);
        }
        
        if($model->load(Yii::$app->request->post())){
            if($model->validate() && $model->save()){
                return $this->redirect(['study-center/index']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('short-fee.php', [
            'model' => $model,
        ]);
    }
    
    public function actionUpdateTransaction($transactionId)
    {
        if (!Yii::$app->user->can(AuthItem::UPDATE_TRANSACTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $otherTransaction = \common\models\OtherTransaction::findById($transactionId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(empty($otherTransaction)){
            throw new \components\exceptions\AppException('Invalid transaction Id');
        }
        
        try{
            $otherTransaction->processScheduler($otherTransaction->id, $otherTransaction->type);
            $this->setSuccessMessage('Transaction has been successfully updated');
            
            return $this->redirect(Yii::$app->request->referrer);
            
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionPrintReceipt($transactionId)
    {
        if (!Yii::$app->user->can(AuthItem::PRINT_RECEIPT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $otherTransaction = \common\models\OtherTransaction::findById($transactionId);
        
        if(empty($otherTransaction)){
            throw new \components\exceptions\AppException('Invalid transaction Id');
        }
        
        $studyCenterModel = StudyCenter::findById($otherTransaction['reference_id'], [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        return $this->renderAjax('@common/views/receipt/renewal-payment-receipt.php', [
            'receipt' => true,
            'paymentDetails' => $otherTransaction,
            'studyCenterModel' => $studyCenterModel
        ]);
    }
    
    public function actionOtherLogin($link)
    {
        if (!Yii::$app->user->can(AuthItem::OTHER_LOGIN)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studyCenterId = Yii::$app->user->getStudyCenter();
        if(!empty($studyCenterId)){
            $guid = StudyCenter::getGuid($studyCenterId);
           
        }
        try {
            if($link == 1){
                $url = 'home/eservices';
            }
            if($link == 2){
                $url = 'home/eservice-history';
            }else{
                $url = 'home/index';
            }
            $studyCentreModel = $this->findByModel($guid);
            if ($studyCentreModel->is_active != 1) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Study Centre is In-Active'));
            }
            $valid = time() + (5 * 60); //5 min
            $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;
            $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $token);
            $token = $secObj->getData();
            // $token = urlencode($token);
            $token = strtr($token, '+/=', '._-');
            $secObj = Security::encrypt(Yii::$app->params['hashKeySSO'], $studyCentreModel->code);
            $code = $secObj->getData();
            // $code = urlencode($code);
            $code = strtr($code, '+/=', '._-');
            $redirectUrl =  Yii::$app->params['examDomain'] . '/auth/sso-login?otp=' . $token.'&code='.$code.'&url='.$url;
            //$redirectUrl =  'http://dev.exam-portal-admin.com' . '/auth/sso-login?otp=' . $token.'&code='.$studyCentreModel ->code;
            return $this->redirect($redirectUrl);
        } catch (Exception $e) {
            throw new \components\exceptions\AppException('Not able to do sso login');
        }
            
    }

    public function actionAddRemark($guid)
   {
        if (!Yii::$app->user->can(AuthItem::ADD_REMARK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new StudyCenterNotification; 
        if ($guid == NULL) {
            
            throw new \components\exceptions\AppException(Yii::t('app', 'Invalid Study Center'));
        }
        $studyCenterModel = $this->findByModel($guid);
        // echo $studyCenterModel->id;
        // die();
        $model->study_center_id = $studyCenterModel->id;
        $model->created_by = Yii::$app->user->id;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Remark added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('add-remark', ['model' => $model]);
    } 

    public function actionRemark($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ADD_REMARK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
         $model = new StudyCenterNotification;
        $studyCenterModel = $this->findByModel($guid);
        $studyCenterId = $studyCenterModel->id;
        $dataProvider = $model->GetRemark($studyCenterId);
        
        return $this->render('remark.php', [
                'dataProvider' => $dataProvider,
                'model' => $model,
                
        ]); 
   }

   public function actionActiveInactiveStudyCenter($guid)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->can(AuthItem::INACTIVE_STUDY_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = StudyCenter::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

            
        $status = ($model->is_active == 1) ? 0 : 1;
        $model->is_active = $status;
        $model->save(TRUE, ['is_active']);

        $this->setSuccessMessage('Study Center Get Inactive successfully.');
        // return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        // study-center/index
        return $this->redirect(\yii\helpers\Url::toRoute(['study-center/index']));

   }

    public function actionGetGeoBlock()
    {
        $districtCode = Yii::$app->request->post('districtCode');
        if (empty($districtCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $geoBlockModel = \common\models\MstGeoBlock::getGeoBlockDropdown(['districtCode' => $districtCode]);

        $template = $this->renderPartial('/common/location/_dropdown.php', ['dropdownArr' => $geoBlockModel, 'prompt' => 'Select Geo Block']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
    
}
