<?php

namespace backend\controllers;

use common\models\base\Student;
use Yii;
use common\models\StudentEservice;
use common\models\caching\ModelCache;
use common\models\MessageTemplate;
use common\models\AuthItem;
use common\models\StudentActivity;

/**
 * Description of StudentEserviceController
 *
 * @author Anshita
 */
class StudentEserviceController extends AdminController
{

    protected $regionalCode = NULL;

    public function beforeAction($action)
    {
        //This is use in ajax calls
        $allowActions = [];
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->user->hasStudentEserviceViewerRole()) {
            $allowActions = ['call-student', 'index', 'view', 'history', 'export-eservice', 'print-form', 'export-address-eservice', 'send-message'];
        }
        if (count($allowActions) > 0 && !\yii\helpers\ArrayHelper::isIn($action->id, $allowActions)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\StudentEserviceSearch();
        $searchModel->regional_code = $this->regionalCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'student-eservice/view',
            'printUrl' => 'student-eservice/print-form'
        ]);
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $model = $this->findByModel($guid);
            $status = ($model->status == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->status = $status;
            $model->save(TRUE, ['status']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    private function findByModel($guid)
    {
        $model = StudentEservice::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access student eservice doesn't exist or deleted.");
        }
        return $model;
    }

    public function actionPrintForm($guid)
    {
        if (!Yii::$app->user->can(AuthItem::PRINT_FORM_STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $paymentDetails = \common\models\StudentEservice::getTransactionDetails($guid);
        $eservicemodel = StudentEservice::findByGuid($guid);

        $studentmodel = \common\models\Student::findById($eservicemodel['student_id']);
        return $this->renderPartial('print-receipt', ['paymentDetails' => $paymentDetails, 'studentModel' => $studentmodel]);
    }

    public function actionView($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $this->__validateAccess($model);
        $data = \common\models\StudentDocument::getDocuments($model->student_id);
        $studentDocuments = \yii\helpers\ArrayHelper::map($data, 'type', 'cdn_path');
        $actionUrl = "/student/view-details";
        $historyUrl = 'history';
        $existMastername = $this->_checkMasternameExists($model);
        $existStudentModel = null;
        if ($existMastername) {
            $existStudentModel = \common\models\Student::findByMasterName($existMastername);
        }
        return $this->render('view', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'actionUrl' => $actionUrl,
            'historyUrl' => $historyUrl,
            'existMastername' => $existMastername,
            'existStudentModel' => $existStudentModel
        ]);
    }

    public function actionRejectEservice()
    {
        if (!Yii::$app->user->can(AuthItem::REJECT_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }

        if (empty($postParams['reason'])) {
            throw new \components\exceptions\AppException("Eservice reject request reason can not be empty.");
        }

        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandCheckerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceVerifierRole() && !Yii::$app->user->hasStudentEserviceApproverRole() && !Yii::$app->user->hasAsstSSSRole() && !Yii::$app->user->hasSOSSSRole() && !Yii::$app->user->hasJDSSSRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not reject this request.');
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $model->status = StudentEservice::STATUS_REJECTED;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'student_eservice_id' => $model->id,
                    'message' => $postParams['reason'],
                    'type' => \common\models\Notification::TYPE_REJECT_ESERVICE,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
                $this->_postRejectionAction($model);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionMoveToPending()
    {
        if (!Yii::$app->user->can(AuthItem::MOVE_TO_PENDING_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();

        if (empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }

        if (empty($postParams['reason'])) {
            throw new \components\exceptions\AppException("Eservice reject request reason can not be empty.");
        }

        if (!Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::IS_NOT_PROCESS) {
            throw new \components\exceptions\AppException('Oops! This Request has been already pending state.');
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $model->status = StudentEservice::IS_NOT_PROCESS;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'student_eservice_id' => $model->id,
                    'message' => $postParams['reason'],
                    'type' => \common\models\Notification::TYPE_PENDING_ESERVICE,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    private function _postRejectionAction($model)
    {
        if ($model->eservice_id == \common\models\Eservice::STUDY_CENTER_CHANGE) {
            $studentId = $model->student_id;
            $studentModel = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $this->_deallocateStudyCenter($model, $studentModel);
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT) {
            $studentId = $model->student_id;
            $studentModel = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $params = [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $model->previous_details
            ];
            $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
            if (!empty($studentSubject)) {
                $studentSubject->result = isset($model->comments) ? $model->comments : 0;
                $studentSubject->modified_by = Yii::$app->user->id;
                $studentSubject->save();
            }
        }
    }

    public function actionMarkMastername()
    {
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }
        if (!Yii::$app->user->can(AuthItem::MARK_MASTERNAME)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (
            !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceApproverRole()
            && !Yii::$app->user->hasEvalApproverRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not reject this request.');
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $model->status = StudentEservice::STATUS_HIGHLIGHTED;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'message' => isset($postParams['comments']) ? $postParams['comments'] : 'Request Confirmed',
                    'student_eservice_id' => $model->id,
                    'type' => \common\models\Notification::TYPE_CONFIRM_ESERVICE,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionApproveEservice()
    {
        if (!Yii::$app->user->can(AuthItem::APPROVE_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }

        $model = $this->findByModel($postParams['requestGuid']);

        if (!Yii::$app->user->hasAdminRole()) {
            if ($model->status == StudentEservice::IS_NOT_PROCESS) {
                throw new \components\exceptions\AppException('Oops! You are not allowed to approve this eservice.');
            }
        }

        if (
            !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceApproverRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $studentModal = \common\models\Student::findById($model->student_id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if ($studentModal['is_deleted'] == 1) {
            throw new \components\exceptions\AppException('Oops! This student doesn\'t exist.');
        }
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not reject this request.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_PART_ADMISSION) {
            $subjects = \common\models\StudentSubject::getStudentSubject($studentModal->id, [
                'notToc' => 1,
            ]);
            $mainSubjectsCount = count($subjects);
            if ($mainSubjectsCount >= 4) {
                throw new \components\exceptions\AppException('Oops! This Part Admission Eservice has not been approval.');
            }
        }
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $model->status = StudentEservice::STATUS_APPROVED;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'message' => isset($postParams['comments']) ? $postParams['comments'] : 'Request Confirmed',
                    'student_eservice_id' => $model->id,
                    'type' => \common\models\Notification::TYPE_CONFIRM_ESERVICE,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);

                $this->_postApprovalAction($model);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionVerifyEservice()
    {
        if (!Yii::$app->user->can(AuthItem::VERIFY_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();

        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }
        $requestGuid = $postParams['requestGuid'];

        $status = StudentEservice::STATUS_VERIFIED;
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandCheckerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceVerifierRole() && !Yii::$app->user->hasStudentEserviceApproverRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        $studentModal = \common\models\Student::findById($model->student_id);
        if ($studentModal['is_deleted'] == 1) {
            throw new \components\exceptions\AppException('Oops! This student doesn\'t exist.');
        }
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not verify this request.');
        }

        if ($model->status == StudentEservice::STATUS_VERIFIED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already verified. so you can not verify this request.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT && isset($model->comments) && !in_array($model->comments, array(\common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE, \common\models\StudentSubject::IS_FAILED))) {
            throw new \components\exceptions\AppException('Oops! Not Elegible for change');
        }

        $comments = $postParams['comments'];
        $this->_changeStatus($model, $status, $comments);

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    private function _changeStatus($model, $status, $comments)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $studentId = $model->student_id;
            $studentModel = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $eserviceModel = \common\models\Eservice::findById($model->eservice_id);

            $model->status = $status;
            if ($model->save(TRUE, ['status'])) {
                if ($status == StudentEservice::STATUS_VERIFIED) {
                    $type = \common\models\Notification::TYPE_VERIFIED_ESERVICE;
                } elseif ($status == StudentEservice::STATUS_REVERIFIED) {
                    $type = \common\models\Notification::TYPE_REVERIFIED_ESERVICE;
                } elseif ($status == StudentEservice::STATUS_FINALVERIFIED) {
                    $type = \common\models\Notification::TYPE_FINALVERIFIED_ESERVICE;
                } elseif ($status == StudentEservice::STATUS_FORWARDED) {
                    $type = \common\models\Notification::TYPE_FORWARDED_ESERVICE;
                }

                $data = [
                    'student_id' => $model->student_id,
                    'student_eservice_id' => $model->id,
                    'message' => $comments,
                    'type' => $type,
                    'user_created_by' => Yii::$app->user->id
                ];
                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
            }

            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionReVerifyEservice()
    {
        if (!Yii::$app->user->can(AuthItem::REVERIFY_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();

        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }
        $status = StudentEservice::STATUS_REVERIFIED;
        $comments = $postParams['comments'];
        if (
            !Yii::$app->user->hasAsstSSSRole() && !Yii::$app->user->hasStudentEserviceApproverRole() && !Yii::$app->user->hasAdminRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not verify this request.');
        }

        if ($model->status == StudentEservice::STATUS_REVERIFIED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already verified. so you can not verify this request.');
        }

        if ($model->status == StudentEservice::STATUS_FINALVERIFIED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already verified. so you can not verify this request.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT && isset($model->comments) && !in_array($model->comments, array(\common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE, \common\models\StudentSubject::IS_FAILED))) {
            throw new \components\exceptions\AppException('Oops! Not Elegible for change');
        }
        $this->_changeStatus($model, $status, $comments);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionFinalVerifyEservice()
    {
        if (!Yii::$app->user->can(AuthItem::FINAL_VERIFY_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();

        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }
        $status = StudentEservice::STATUS_FINALVERIFIED;
        $comments = $postParams['comments'];

        if (
            !Yii::$app->user->hasSOSSSRole() && !Yii::$app->user->hasStudentEserviceApproverRole() && !Yii::$app->user->hasAdminRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not verify this request.');
        }

        if ($model->status == StudentEservice::STATUS_FINALVERIFIED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already verified. so you can not verify this request.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT && isset($model->comments) && !in_array($model->comments, array(\common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE, \common\models\StudentSubject::IS_FAILED))) {
            throw new \components\exceptions\AppException('Oops! Not Elegible for change');
        }

        $this->_changeStatus($model, $status, $comments);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionForwardEservice()
    {
        if (!Yii::$app->user->can(AuthItem::FORWARD_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();

        if (!isset($postParams['requestGuid']) || empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }
        $status = StudentEservice::STATUS_FORWARDED;
        $comments = $postParams['comments'];

        if (
            !Yii::$app->user->hasJDSSSRole() && !Yii::$app->user->hasStudentEserviceApproverRole() && !Yii::$app->user->hasAdminRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($postParams['requestGuid']);
        if ($model->status == StudentEservice::STATUS_REJECTED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already rejected.');
        }

        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you can not verify this request.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT && isset($model->comments) && !in_array($model->comments, array(\common\models\StudentSubject::IS_ELIGIBLE_FOR_CHANGE, \common\models\StudentSubject::IS_FAILED))) {
            throw new \components\exceptions\AppException('Oops! Not Elegible for change');
        }

        $this->_changeStatus($model, $status, $comments);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    private function _checkMasternameExists($model)
    {
        $studentId = $model->student_id;
        $studentModel = \common\models\Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (in_array($model->eservice_id, array(
            \common\models\Eservice::NAME_CORRECTION,
            \common\models\Eservice::NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($model->updated_details),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
        }
        if (in_array($model->eservice_id, array(
            \common\models\Eservice::FATHER_NAME_CORRECTION,
            \common\models\Eservice::FATHER_NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($model->updated_details),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
        }

        if (in_array($model->eservice_id, array(
            \common\models\Eservice::MOTHER_NAME_CORRECTION,
            \common\models\Eservice::MOTHER_NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($model->updated_details),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
        }

        if (in_array($model->eservice_id, array(
            \common\models\Eservice::DOB_CORRECTION,
            \common\models\Eservice::DOB_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($model->updated_details)),
                'gender' => strtolower($studentModel->gender),
            ];
        }

        if ($model->eservice_id == \common\models\Eservice::GENDER_CHANGE) {
            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($model->updated_details),
            ];
        }

        if (empty($params)) {
            return false;
        }
        $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params, $studentModel->id);

        $newStudentDataString = \components\Helper::convertParamsToString($params);
        if ($existMasterName) {
            return $newStudentDataString;
        }

        return false;
    }

    private function _postApprovalAction($model)
    {
        $studentId = $model->student_id;
        $studentModel = \common\models\Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $eserviceModel = \common\models\Eservice::findById($model->eservice_id);
        $params['validUpto'] = $eserviceModel['valid_upto'];
        $params['academicCode'] = $studentModel->academic_year_code;
        $params['blockCode'] = $studentModel->block_code;
        $params['streamCode'] = $studentModel->stream_code;
        $params['result'] = $studentModel->is_result;
        $params['validationType'] = $eserviceModel['validation_type'];
        $params['eserviceId'] = $model->eservice_id;
        \common\models\Eservice::checkValidation($params, $studentId, FALSE, FALSE);

        if (in_array($model->eservice_id, array(
            \common\models\Eservice::NAME_CORRECTION,
            \common\models\Eservice::NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($model->updated_details),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
            $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params, $studentModel->id);

            $newStudentDataString = \components\Helper::convertParamsToString($params);
            if ($existMasterName) {
                throw new \components\exceptions\AppException('Oops! Not Elegible for change. Unique Name, Mother\'s Name, Father\'s Name, Date of Birth, Gender validation failed - Mastername exists -  ' . $newStudentDataString);
            }

            $studentModel->name = strtoupper(trim($model->updated_details));
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {

                throw new \components\exceptions\AppException('Oops! Unable to save ' . implode(", ", $studentModel->errors));
            }
        }
        if (in_array($model->eservice_id, array(
            \common\models\Eservice::FATHER_NAME_CORRECTION,
            \common\models\Eservice::FATHER_NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($model->updated_details),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
            $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params,  $studentModel->id);
            $newStudentDataString = \components\Helper::convertParamsToString($params);
            if ($existMasterName) {
                throw new \components\exceptions\AppException('Oops! Not Elegible for change. Unique Name, Mother\'s Name, Father\'s Name, Date of Birth, Gender validation failed - Mastername exists -  ' . $newStudentDataString);
            }

            $studentModel->father_name = strtoupper(trim($model->updated_details));
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save' . json_encode($studentModel->errors));
            }
        }
        if (in_array($model->eservice_id, array(
            \common\models\Eservice::MOTHER_NAME_CORRECTION,
            \common\models\Eservice::MOTHER_NAME_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($model->updated_details),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($studentModel->gender),
            ];
            $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params, $studentModel->id);

            $newStudentDataString = \components\Helper::convertParamsToString($params);
            if ($existMasterName) {
                throw new \components\exceptions\AppException('Oops! Not Elegible for change. Unique Name, Mother\'s Name, Father\'s Name, Date of Birth, Gender validation failed - Mastername exists -  ' . $newStudentDataString);
            }

            $studentModel->mother_name = strtoupper(trim($model->updated_details));
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save' . json_encode($studentModel->errors));
            }
        }
        if (in_array($model->eservice_id, array(
            \common\models\Eservice::GUARDIAN_NAME_CORRECTION,
            \common\models\Eservice::GUARDIAN_NAME_CHANGE,
        ))) {
            $studentModel->guardian_name = strtoupper(trim($model->updated_details));
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save' . json_encode($studentModel->errors));
            }
        }
        if ($model->eservice_id == \common\models\Eservice::RELIGION_CHANGE) {
            $studentModel->religion_id = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }
        if ($model->eservice_id == \common\models\Eservice::PREV_QUALIFICATION_CHANGE) {
            \common\models\Eservice::checkPrevQualificationValidation($model->updated_details, $studentId, $studentModel->course_code, $studentModel->part_admission);
            $studentModel->previous_qualification_id = $model->updated_details;
            $comments = json_decode($model->comments);
            if ($comments->previous_status != $comments->new_status) {
                $studentModel->previous_qualification_status = $comments->new_status;
            }
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            $this->_updateDocument($model, $studentId);
        }
        if ($model->eservice_id == \common\models\Eservice::X_PASSING_YEAR_CHANGE) {
            $studentModel->x_passing_year = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            $this->_updateDocument($model, $studentId);
        }
        if ($model->eservice_id == \common\models\Eservice::PHOTOGRAPH_CHANGE) {
            $this->_updateDocument($model, $studentId);
        }
        if ($model->eservice_id == \common\models\Eservice::STUDY_MEDIUM_CHANGE) {
            $studentModel->medium_code = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_MOBILE_NUMBER) {
            StudentEservice::checkMobileValidation($model->updated_details);

            $oldMobile = $studentModel->mobile_no;
            $newMobile = $model->updated_details;
            $studentModel->mobile_no = $newMobile;
            $studentModel->alternate_mobile = $oldMobile;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::SOCIAL_CATEGORY_CHANGE) {
            $studentModel->social_class_id = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            $this->_updateDocument($model, $studentId);
        }

        if (in_array($model->eservice_id, array(
            \common\models\Eservice::DOB_CORRECTION,
            \common\models\Eservice::DOB_CHANGE,
        ))) {

            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($model->updated_details)),
                'gender' => strtolower($studentModel->gender),
            ];
            $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params);

            $newStudentDataString = \components\Helper::convertParamsToString($params);
            if ($existMasterName) {
                throw new \components\exceptions\AppException('Oops! Not Elegible for change. Unique Name, Mother\'s Name, Father\'s Name, Date of Birth, Gender validation failed - Mastername exists -  ' . $newStudentDataString);
            }

            $studentModel->date_of_birth = date('Y-m-d', strtotime($model->updated_details));
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            $this->_updateDocument($model, $studentId);
        }

        if ($model->eservice_id == \common\models\Eservice::RE_UPLOAD_TMA) {

            $updatedDetails = json_decode($model->updated_details, true);
            $subjectCode = $updatedDetails['subject_code'];
            $tmaMediumCode = $updatedDetails['tma_medium_code'];
            $studentSubjectModal = \common\models\StudentSubject::findByStudentId($studentId, [
                'subjectCode' => $subjectCode,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            $studentSubjectModal->subject_code = $subjectCode;
            $studentSubjectModal->tma_media_id = $model->media_id;
            $studentSubjectModal->tma_medium_code = $tmaMediumCode;
            $studentSubjectModal->modified_by = Yii::$app->user->id;
            if (!$studentSubjectModal->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentSubjectModal->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::DISABILITY_CHANGE) {
            $studentModel->disability_id = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            $this->_updateDocument($model, $studentId);
        }


        if ($model->eservice_id == \common\models\Eservice::GENDER_CHANGE) {
            $params = [
                'name' => strtolower($studentModel->name),
                'motherName' => strtolower($studentModel->mother_name),
                'fatherName' => strtolower($studentModel->father_name),
                'dob' => date('Y-m-d', strtotime($studentModel->date_of_birth)),
                'gender' => strtolower($model->updated_details),
            ];
            $existMasterName = \common\models\Student::checkUniqueStudent($studentModel->course_code, $params);

            $newStudentDataString = \components\Helper::convertParamsToString($params);
            if ($existMasterName) {
                throw new \components\exceptions\AppException('Oops! Not Elegible for change. Unique Name, Mother\'s Name, Father\'s Name, Date of Birth, Gender validation failed - Mastername exists -  ' . $newStudentDataString);
            }

            $studentModel->gender = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::STUDY_CENTER_CHANGE) {
            StudentEservice::allocateStudyCenter($model, $studentId);
        }

        if ($model->eservice_id == \common\models\Eservice::ADD_SUBJECT) {
            $subjectCode = $model->updated_details;
            StudentEservice::addSubjects($subjectCode, $model->student_id);
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_SUBJECT) {
            StudentEservice::changeSubjects($model, $model->student_id);
        }

        if ($model->eservice_id == \common\models\Eservice::ADD_TOC) {
            StudentEservice::addTOCSubjects($model, $model->student_id);
            $this->_updateDocument($model, $studentId);
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_PERMANENT_ADDRESS) {
            StudentEservice::changeAddress($model, $model->student_id, \common\models\StudentAddress::TYPE_PERMANENT);
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS) {
            StudentEservice::changeAddress($model, $model->student_id, \common\models\StudentAddress::TYPE_CORRESPONDENCE);
        }

        if ($model->eservice_id == \common\models\Eservice::DIVYANG) {
            StudentEservice::addStudentWriter($model);
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_BOARD) {
            $studentModel->previous_board = $model->updated_details;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::TOC_LATE_FEE) {
            $studentModel->is_toc_fee_due = 0;
            $studentModel->modified_by = Yii::$app->user->id;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_STUDENT_SIGNATURE) {
            $this->_updateDocument($model, $studentId);
        }
        if ($model->eservice_id == \common\models\Eservice::CHANGE_PART_ADMISSION) {
            $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id, [
                'notToc' => 1,
            ]);
            $mainSubjectsCount = count($subjects);
            if ($mainSubjectsCount < 5) {
                $studentModel->part_admission = 1;
                $studentModel->modified_by = Yii::$app->user->id;
                if (!$studentModel->save()) {
                    throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
                }
            }
        }

        if (in_array($model->eservice_id, array(
            \common\models\Eservice::REMOVE_TOC,
            \common\models\Eservice::REMOVE_SUBJECT
        ))) {
            StudentEservice::removeSubject($model, $studentId);
            $this->setSuccessMessage('Remove Subject Successfully.');
        }

        if ($model->eservice_id == \common\models\Eservice::CHANGE_COURSE) {
            $courseCode = $model->updated_details;
            $studentModel->course_code = $courseCode;
            $studentModel->modified_by = Yii::$app->user->id;
            $studentModel->form_step = 3;
            $studentModel->application_status = 0;
            if (!$studentModel->save()) {
                throw new \components\exceptions\AppException('Oops! Unable to save ' . json_encode($studentModel->errors));
            }
            \common\models\StudentSubject::deleteAll(['student_id' => $studentModel->id]);
            \common\models\StudentStudyCenter::deleteAll(['student_id' => $studentModel->id]);
            $this->setSuccessMessage('Course changed successfully.');
        }
    }

    private function _deallocateStudyCenter($model, $studentModel)
    {
        if ($studentModel->stream_code == \common\models\Stream::STREAM_1CODE) {
            $streamCode = $studentModel->stream_code;
            $blockCode = $studentModel->block_code;
            $academicYear = $studentModel->academic_year_code;
            StudentEservice::updateStudyCenter($model, $streamCode, $blockCode, $academicYear, false);
        }
    }

    private function _updateDocument($model, $studentId)
    {
        if ($model->eservice_id == \common\models\Eservice::PREV_QUALIFICATION_CHANGE) {
            $type = \common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::PHOTOGRAPH_CHANGE) {
            $type = \common\models\StudentDocument::PHOTO;
        }
        if ($model->eservice_id == \common\models\Eservice::CHANGE_STUDENT_SIGNATURE) {
            $type = \common\models\StudentDocument::SIGNATURE;
        }
        if ($model->eservice_id == \common\models\Eservice::DOB_CORRECTION) {
            $type = \common\models\StudentDocument::BIRTH_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::DOB_CHANGE) {
            $type = \common\models\StudentDocument::BIRTH_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::SOCIAL_CATEGORY_CHANGE) {
            $type = \common\models\StudentDocument::CATEGORY_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::DISABILITY_CHANGE) {
            $type = \common\models\StudentDocument::DISABILITY_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::ADD_TOC) {
            $type = \common\models\StudentDocument::PREV_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::STUDY_CENTER_CHANGE) {
            $type = \common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE;
        }
        if ($model->eservice_id == \common\models\Eservice::X_PASSING_YEAR_CHANGE) {
            $type = \common\models\StudentDocument::X_CERTIFICATE;
        }
        $queryParams = [
            'type' => $type,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ];
        $documentModel = \common\models\StudentDocument::findByStudentId($studentId, $queryParams);
        if ($documentModel === NULL) {
            $documentModel = new \common\models\StudentDocument();
            $documentModel['type'] = $type;
            $documentModel['student_id'] = $studentId;
            $documentModel->media_id = '';
        }

        if (in_array($model->eservice_id, [\common\models\Eservice::PHOTOGRAPH_CHANGE, \common\models\Eservice::CHANGE_STUDENT_SIGNATURE])) {
            $new_document = $model->previous_media_id;
            $model->previous_media_id = $documentModel->media_id;
            if ($model->save()) {
                $documentModel->media_id = $new_document;
                $documentModel->save();
            }
        } else {
            $model->previous_media_id = $documentModel->media_id;
            if ($model->save()) {
                $documentModel->media_id = $model->media_id;
                $documentModel->save();
            }
        }
    }

    private function __validateAccess($model)
    {
        $studentId = $model->student_id;
        $params['selectCols'] = array('id', 'regional_code', 'pay_status', 'name', 'stream_code');
        $studentModel = \common\models\Student::findById($studentId, $params);
        // Validation against regional verifier and maker
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudentEserviceVerifierRole() || Yii::$app->user->hasStudentEserviceMakerRole()) {
            if ($studentModel['regional_code'] != $this->regionalCode) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }

        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            if (!\yii\helpers\ArrayHelper::isIn($studentModel['stream_code'], [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE,])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
        // Asst SSS & SO SSS can see ony not approved list
        if (Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasSOSSSRole()) {
            if ($model->status == StudentEservice::STATUS_APPROVED) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
    }

    public function actionComment($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE_COMMENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        $comments = \common\models\Notification::getStudentEserviceComments($model->id);

        return $this->render('comment', [
            'comments' => $comments
        ]);
    }

    public function actionActivity($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE_ACTIVITY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);

        $searchModel = new \common\models\search\StudentActivitySearch;
        $searchModel->student_eservice_id = $model->id;
        $searchModel->application_type = \common\models\StudentActivity::APPLICATION_TYPE_ESERVICE;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionHistory($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ESERVICE_HISTORY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['selectCols'] = array('id', 'enrollment_no', 'reference_no', 'name', 'course_code', 'block_code', 'academic_year_code', 'stream_code', 'regional_code', 'pay_status');
        $studentModel = \common\models\Student::findByGuid($guid, $params);
        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            if ((int) $studentModel['regional_code'] !== (int) $this->regionalCode || $studentModel['pay_status'] != \common\models\Student::PAY_STATUS_PAID) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }

        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            if (!\yii\helpers\ArrayHelper::isIn($studentModel['stream_code'], [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE,]) || $studentModel['pay_status'] != \common\models\Student::PAY_STATUS_PAID) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
        $searchModel = new \common\models\search\StudentEserviceSearch();
        $searchModel->student_id = $studentModel['id'];
        $searchModel->regional_code = $this->regionalCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('history', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'student-eservice/view',
            'studentModel' => $studentModel
        ]);
    }

    /**
     * Exports csv file
     */
    public function actionExportEservice()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        ini_set('memory_limit', '-1');
        set_time_limit(-1);

        $searchModel = new \common\models\search\StudentEserviceSearch();
        $searchModel->regional_code = $this->regionalCode;
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, [], true);
        $headerFields = [
            'S.No.',
            'Eservice',
            'Academic Year Code',
            'Student Name',
            'Course Code',
            'Enrollment No',
            'Reference No',
            'Request Date',
            'Request ID',
            'Previous Details',
            'Updated Details',
            'Status'
        ];

        $delimiter = ",";
        $filename = "student_eservices_" . time() . ".csv";


        //create a file pointer
        $fileObj = fopen('php://memory', 'w');
        fputcsv($fileObj, $headerFields, $delimiter);

        $i = 1;
        foreach ($exportData as $data) {
            array_unshift($data, $i);
            fputcsv($fileObj, $data, $delimiter);
            $i++;
        }

        fseek($fileObj, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($fileObj);
        exit();
    }

    /**
     * Exports csv file
     */
    public function actionExportAddressEservice()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_ADDRESS_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (
            !Yii::$app->user->hasAdminRole()
            && !Yii::$app->user->hasSubAdminRole() &&  !Yii::$app->user->hasStudentEserviceViewerRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $params = \Yii::$app->request->queryParams;
        $searchModel = new \common\models\search\StudentEserviceSearch();
        $searchModel->regional_code = $this->regionalCode;
        $exportData = $searchModel->search(\Yii::$app->request->queryParams, [], false, TRUE);
        $headerFields = [
            'S.No.',
            'Eservice',
            'Academic Year Code',
            'Student Name',
            'Course Code',
            'Enrollment No',
            'Reference No',
            'Request Date',
            'Request ID',
            'Address'
        ];

        $delimiter = ",";
        $filename = "student_eservices_" . time() . ".csv";


        //create a file pointer
        $fileObj = fopen('php://memory', 'w');
        fputcsv($fileObj, $headerFields, $delimiter);

        $i = 1;
        foreach ($exportData as $data) {
            unset($data['student_id']);
            array_unshift($data, $i);
            fputcsv($fileObj, $data, $delimiter);
            $i++;
        }

        fseek($fileObj, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($fileObj);
        exit();
    }

    public function actionBulkApprove()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_APPROVE_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();

        if (
            !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasStudentEserviceApproverRole()
        ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach ($postParams['students'] as $student) {
            $temp = json_decode($student);
            $model = StudentEservice::findById($temp, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($model->status == StudentEservice::STATUS_REJECTED) {
                $messages[] = "Student Eservice -$model->id , Request Id :- $model->request_id can't be approved ,It has  already been rejected.";
                continue;
            }

            if ($model->status == StudentEservice::STATUS_APPROVED) {
                $messages[] = "Student Eservice -$model->id , Request Code :- $model->request_id can't be approved , It has  already been approved";
                continue;
            }

            if ($model->status == StudentEservice::STATUS_SUSPENDED) {
                $messages[] = "Student Eservice -$model->id , Request Code :- $model->request_id can't be approved , It has already been suspended";
                continue;
            }

            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $model->status = StudentEservice::STATUS_APPROVED;
                if ($model->save(TRUE, ['status'])) {
                    $data = [
                        'student_id' => $model->student_id,
                        'message' => 'Request Confirmed',
                        'student_eservice_id' => $model->id,
                        'type' => \common\models\Notification::TYPE_CONFIRM_ESERVICE,
                        'user_created_by' => Yii::$app->user->id
                    ];

                    (new \common\models\Notification)->saveNotification($data);

                    (new StudentActivity)->saveLog([
                        'student_id' => $model->student_id,
                        'application_status' => $model->status,
                        'student_eservice_id' => $model->id,
                        'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                        'user_by' => Yii::$app->user->id
                    ]);
                    $this->_postApprovalAction($model);
                    $transaction->commit();
                } else {
                    $messages[] = "Student Id:- $model->student_id, Request Id :- $model->request_id raised error:-" . $model->errors();
                    continue;
                }
            } catch (\Exception $ex) {
                $transaction->rollBack();
                $model->status = StudentEservice::STATUS_SUSPENDED;
                $model->save(TRUE, ['status']);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'comments' => "Student Id:- $model->student_id, Request Id :- $model->request_id raised error:-" . $ex->getMessage(),
                    'user_by' => Yii::$app->user->id
                ]);
                $messages[] = "Student Id:- $model->student_id, Request Id :- $model->request_id raised error:-" . $ex->getMessage();
            }
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionBulkReject()
    {
        if (!Yii::$app->user->can(AuthItem::BULK_REJECT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasOnDemandMakerRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasOnDemandCheckerRole() && !Yii::$app->user->hasStudentEserviceMakerRole() && !Yii::$app->user->hasStudentEserviceVerifierRole() && !Yii::$app->user->hasStudentEserviceApproverRole() && !Yii::$app->user->hasAsstSSSRole() && !Yii::$app->user->hasSOSSSRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['students']) || empty($postParams['students'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $messages = [];
        foreach ($postParams['students'] as $student) {
            $temp = json_decode($student);
            $model = StudentEservice::findById($temp, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model->status == StudentEservice::STATUS_REJECTED) {
                $messages[] = "Student Eservice -$model->id , Request Code :- $model->request_id can't be rejected , It has  already been rejected";
                continue;
            }

            if ($model->status == StudentEservice::STATUS_APPROVED) {
                $messages[] = "Student Eservice -$model->id , Request Code :- $model->request_id can't be rejected , It has  already been approved";
                continue;
            }

            $transaction = \Yii::$app->db->beginTransaction();

            try {
                $model->status = StudentEservice::STATUS_REJECTED;
                if ($model->save(TRUE, ['status'])) {
                    $data = [
                        'student_id' => $model->student_id,
                        'student_eservice_id' => $model->id,
                        'message' => $postParams['message'],
                        'type' => \common\models\Notification::TYPE_REJECT_ESERVICE,
                        'user_created_by' => Yii::$app->user->id
                    ];

                    (new \common\models\Notification)->saveNotification($data);

                    (new StudentActivity)->saveLog([
                        'student_id' => $model->student_id,
                        'application_status' => $model->status,
                        'student_eservice_id' => $model->id,
                        'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                        'user_by' => Yii::$app->user->id
                    ]);
                    $this->_postRejectionAction($model);
                    $transaction->commit();
                } else {
                    $messages[] = "Student Id:- $model->student_id, Request Id :- $model->request_id raised error:-" . $model->errors();
                    continue;
                }
            } catch (\Exception $ex) {
                $transaction->rollBack();
                $messages[] = "Student Id:- $model->student_id, Request Id :- $model->request_id raised error:-" . $ex->getMessage();
            }
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

    public function actionSendMessage()
    {
        if (!Yii::$app->user->can(AuthItem::SEND_MESSAGE_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['students']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry student(s) or message can not be empty.");
        }

        //Logging message on database
        $messageId = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_MESSAGE,
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);

        $mobiles = [];
        foreach ($postParams['students'] as $student) {
            $temp = json_decode($student);
            $model = StudentEservice::findById($temp, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($model === null) {
                continue;
            }

            $mobiles[] = $model->student->mobile_no;

            (new \common\models\StudentConnection)->saveConnection([
                'message_log_id' => $messageId,
                'student_id' => $model->student_id
            ]);
        }

        $messageTemplate = MessageTemplate::findByType(MessageTemplate::TEMPLATE_SMS, ['service' => MessageTemplate::STUDENT_SUMMARY_BULK]);
        if ($messageTemplate == NULL) {
            throw new \components\exceptions\AppException("Sorry Message template not found.");
        }

        $template = $messageTemplate['template'];
        $templateId = $messageTemplate['template_id'];

        $message = str_replace('{{var}}', $postParams['message'], $template);

        try {
            \Yii::$app->sms->sendMessage($mobiles, $templateId, ['message' => $message]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionExportAddress()
    {
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $exportData = array();
        $headerFields = ['S.No.', 'Eservice', 'Academic Year Code', 'Student Name', 'Course Code', 'Enrollment No', 'Reference No', 'Address'];
        $delimiter = ",";
        $filename = "student_addresses_" . time() . ".csv";


        $fileObj = fopen('php://memory', 'w');
        fputcsv($fileObj, $headerFields, $delimiter);

        $i = 1;
        foreach ($exportData as $data) {
            array_unshift($data, $i);
            fputcsv($fileObj, $data, $delimiter);
            $i++;
        }

        fseek($fileObj, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        fpassthru($fileObj);
        exit();
    }

    public function actionSendEmail()
    {
        if (!Yii::$app->user->can(AuthItem::SEND_EMAIL_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['students'])) {
            throw new \components\exceptions\AppException("Sorry student(s) can not be empty.");
        }

        if (empty($postParams['subject']) || empty($postParams['message'])) {
            throw new \components\exceptions\AppException("Sorry Email subject or message can not be empty.");
        }

        //Logging message on database
        $messageId = (new \common\models\MessageLog)->saveMessage([
            'type' => \common\models\MessageLog::TYPE_EMAIL,
            'subject' => $postParams['subject'],
            'message' => $postParams['message'],
            'created_by' => Yii::$app->user->id
        ]);

        try {

            foreach ($postParams['students'] as $student) {
                $temp = json_decode($student);
                $model = StudentEservice::findById($temp, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);

                if ($model === null) {
                    continue;
                }

                (new \common\models\StudentConnection)->saveConnection([
                    'message_log_id' => $messageId,
                    'student_id' => $model->student_id
                ]);

                //Send Email To Students
                Yii::$app->email->sendStudentEmail($model->student_id, $messageId);
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Server Raise Error:" . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionCallStudent()
    {
        if (!Yii::$app->user->can(AuthItem::CALL_STUDENT_ESERVICEC)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $guid = Yii::$app->request->post('guid');
        if (empty($guid)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.request'));
        }

        $model = $this->findByModel($guid);

        $studentModel = \common\models\Student::findById($model->student_id);
        $params['call_to'] = $studentModel['mobile_no'];
        if (empty(\Yii::$app->user->identity->mobile) || \Yii::$app->user->identity->mobile == '') {
            throw new \components\exceptions\AppException('Update Calling No');
        }
        $params['calling_no'] = \Yii::$app->user->identity->mobile;
        $c2ccall = \components\C2CCall::getInstance();
        $c2ccall->callUser($params);
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionForwardToComputerUnitEservice()
    {
        if (!Yii::$app->user->can(AuthItem::FORWARD_TO_COMPUTER_UNIT_ESERVICE_REQUEST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['requestGuid'])) {
            throw new \components\exceptions\AppException("Oops! You trying to update eservice request doesn't exist.");
        }

        if (empty($postParams['reason'])) {
            throw new \components\exceptions\AppException("Eservice Forward To Computer Unit request reason can not be empty.");
        }

        $model = $this->findByModel($postParams['requestGuid']);


        if ($model->status == StudentEservice::STATUS_APPROVED) {
            throw new \components\exceptions\AppException('Oops! This Request has been already approved. so you cannot forward this request.');
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $model->status = StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT;
            if ($model->save(TRUE, ['status'])) {
                $data = [
                    'student_id' => $model->student_id,
                    'student_eservice_id' => $model->id,
                    'message' => $postParams['reason'],
                    'type' => \common\models\Notification::TYPE_FORWARDED_TO_COMPUTER_UNIT_ESERVICE,
                    'user_created_by' => Yii::$app->user->id
                ];

                (new \common\models\Notification)->saveNotification($data);

                (new StudentActivity)->saveLog([
                    'student_id' => $model->student_id,
                    'application_status' => $model->status,
                    'student_eservice_id' => $model->id,
                    'comments' => $postParams['reason'],
                    'application_type' => StudentActivity::APPLICATION_TYPE_ESERVICE,
                    'user_by' => Yii::$app->user->id
                ]);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
}
