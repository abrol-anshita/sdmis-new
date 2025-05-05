<?php

namespace common\models;

use Yii;
use common\models\base\StudentEservice as BaseStudentEservice;
use common\models\caching\ModelCache;
use common\models\Eservice;

class StudentEservice extends BaseStudentEservice
{

    const IS_NOT_PROCESS = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_VERIFIED = 3;
    const STATUS_REVERIFIED = 4;
    const STATUS_FINALVERIFIED = 5;
    const STATUS_FORWARDED = 6;
    const STATUS_FORWARDED_EVAL_VERIFIER = 7;
    const STATUS_FORWARDED_EVAL_APPROVER = 8;
    const STATUS_SUSPENDED = 9;
    const STATUS_HIGHLIGHTED = 10;
    const STATUS_FORWARD_TO_COMPUTER_UNIT = 11;
    const DELIVERY_BY_HAND = 1;
    const DELIVERY_BY_POST = 2;

    public $academicYearCode;
    public $studentCourseCode;
    public $studentName;
    public $referenceNo;
    public $enrollmentNo;
    public $studentGuid;

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['document', 'previous_details', 'updated_details', 'comments', 'request_id','delivery_mode','status','status_on']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'document' => 'cleanEncodeUTF8',
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
                        'delivery_mode' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'status_on' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'document' => 'cleanEncodeUTF8',
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
                        'delivery_mode' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'status_on' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        $modelAQ->select($tableName . '.*');
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studentId'])) {
            if(is_array($params['studentId'])){
                $modelAQ->andWhere(['IN', $tableName . '.student_id', $params['studentId']]);
            } else {
                $modelAQ->andWhere($tableName . '.student_id=:studentId', [':studentId' => $params['studentId']]);
            }
        }

        if (isset($params['eserviceId'])) {
            $modelAQ->andWhere($tableName . '.eservice_id =:eserviceId', [':eserviceId' => $params['eserviceId']]);
        }

        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fees_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }

        if (isset($params['requestStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:requestStatus', [':requestStatus' => $params['requestStatus']]);
        }

        if (isset($params['inRequestStatus'])) {
            $modelAQ->andWhere(['IN', $tableName . '.status', $params['inRequestStatus']]);
        }

        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = student_eservice.student_id');
        }

        if (isset($params['joinEservice'])) {
            $modelAQ->innerJoin('eservice', 'eservice.id = student_eservice.eservice_id');
        }

        if (isset($params['joinStudentFee'])) {
            $modelAQ->innerJoin('student_fee', 'student_fee.id = student_eservice.student_fees_id');
            $modelAQ->andWhere('student_fee.module = :module', [':module' => StudentFee::MODULE_E_SERVICES]);
            if (isset($params['joinTransaction'])) {
                $modelAQ->innerJoin('transaction', 'transaction.student_fees_id = student_eservice.student_fees_id');
            }
        }

        if (isset($params['examCenterId'])) {
            $modelAQ->andWhere($tableName . '.updated_details =:examCenterId', [':examCenterId' => $params['examCenterId']]);
        }

        if (isset($params['updatedDetails'])) {
            $modelAQ->andWhere($tableName . '.updated_details =:updatedDetails', [':updatedDetails' => $params['updatedDetails']]);
        }

        if (isset($params['createdOn'])) {
            $modelAQ->andWhere($tableName . '.created_on >=:createdOn', [':createdOn' => $params['createdOn']]);
        }

        if (isset($params['studentFeeIdIsNull'])) {
            $modelAQ->andWhere($tableName . '.student_fees_id IS NULL');
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
        if ($rawSql == 'SELECT `student_eservice`.* FROM `student_eservice`') {
            throw new \components\exceptions\AppException('Student Eservice Model parameter empty case.');
        }

//        echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByStudentFeeId($studentFeeId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeeId' => $studentFeeId], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByExamCenterId($examCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterId' => $examCenterId], $params));
    }

    /**
     * called after successful payment of eservice
     * to perform post payment steps
     * @param type $params
     * @throws \components\exceptions\AppException
     */
    public static function processAfterEServicePayment($params)
    {
        $studentFeeId = $params['studentFeeId'];
        $studentId = $params['studentId'];
        $status = 0;
        $result = StudentFee::processAfterPayment($studentFeeId);
        if ($result) {
            $studentFeeModel = StudentFee::findById($studentFeeId);
            $otherDetails = $studentFeeModel['other_details'];
            $otherDetails = json_decode($otherDetails);
            foreach ($otherDetails as $key => $val) {
                try {
                    $eserviceId = $val->eservice_id;
//                    if($eserviceId == Eservice::ADD_SUBJECT){
//                        $subjectCodes[] =  $val->updated_details;
//                         $status = 1;
//                    }
                    $model = new StudentEservice();
                    $model->eservice_id = $val->eservice_id;
                    $model->student_id = $val->student_id;
                    $model->updated_details = isset($val->updated_details) ? $val->updated_details : '';
                    $model->previous_details = isset($val->previous_details) ?  $val->previous_details : '';
                    $model->media_id = isset($val->media_id) ? $val->media_id : '';
                    $model->previous_media_id = isset($val->previous_media_id) ? $val->previous_media_id : '';
                    $model->comments = isset($val->comments) ? $val->comments : '';
                    $model->delivery_mode = isset($val->delivery_mode) ? $val->delivery_mode : '';
                    $model->student_fees_id = $studentFeeId;
                    $model->document = isset($val->document) ? $val->document : '';
                    $model->created_by = $studentId;
                    $model->modified_by = $studentId;
                    $model->status = $status;
                    if (in_array($eserviceId, Eservice::autoApprovedEservices())) {
                        $model->status = self::STATUS_APPROVED;
                    }
//                    $existsPending = self::findByStudentId($studentId, [
//                        'eserviceId' => $val->eservice_id,
//                        'inRequestStatus' => [self::IS_NOT_PROCESS],
//                        'existOnly' => true
//                    ]);
//                    if($existsPending && !in_array($model->eservice_id, [Eservice::ADD_SUBJECT, Eservice::CHANGE_SUBJECT])){
//                        return false;
//                    }
                    if ($eserviceId == Eservice::CHANGE_EXAM_CENTER) {
                        self::updateExistingChangeExamCenter($studentId, [
                            'studentFeeId' => $studentFeeId,
                        ]);
                    }
                    $existSameEntry = self::findByStudentId($studentId, [
                                'eserviceId' => $val->eservice_id,
                                'studentFeeId' => $studentFeeId,
                                'existOnly' => true
                    ]);
                    if ($existSameEntry) {
                        return false;
                    }
                    if ($model->save()) {
                        $studentEserviceId = $model->id;
                        self::generateRequestId($val->eservice_id, $studentEserviceId);
//                        if($eserviceId == Eservice::ADD_SUBJECT){
//                            self::addSubjects($subjectCodes, $studentId);
//                        }
                        if ($eserviceId == Eservice::STUDY_CENTER_CHANGE) {
                            StudyCenterSeat::calculateScSeats($val->updated_details, $studentId);
                        }

                        if ($eserviceId == Eservice::CHANGE_SUBJECT) {
                            StudentSubject::updateResultForChange($val->previous_details, $studentId);
                        }

                        if (in_array($eserviceId, [Eservice::CHANGE_BLOCK, Eservice::CHANGE_STREAM])) {
                            Student::changeStudentData($studentId, [
                                'eserviceId' => $eserviceId,
                                'updatedDetails' => $val->updated_details
                            ]);
                        }

                        if ($eserviceId == Eservice::CHANGE_BOARD) {
                            self::checkBoardChange($studentId, $val->updated_details);
                        }

                        if (in_array($eserviceId, Eservice::autoApprovedEservices())) {
                            $temp['eserviceId'] = $eserviceId;
                            $temp['updatedDetails'] = isset($val->updated_details) ? $val->updated_details : '';
                            $temp['comments'] = isset($val->comments) ? $val->comments : '';
                            self::autoApproveEservices($studentId, $temp);
                        }

//                        if($eserviceId == Eservice::STUDY_CENTER_CHANGE){
//                            self::allocateStudyCenter($val, $studentId);
//                        }
                        if ($eserviceId == Eservice::CHANGE_EXAM_CENTER && !empty($val->updatedRecords)) {
                            self::UpdateChangeExamCenterModel($val->updatedRecords);
                        }
                        self::sendReceiptEmail($studentEserviceId, $eserviceId);
                    }
                }
                catch (\Exception $ex) {
                    return false;
                }
            }
        }
    }

    public static function updateExistingChangeExamCenter($studentId, $params = [])
    {
        $model = self::findByStudentId($studentId, [
                    'eserviceId' => Eservice::CHANGE_EXAM_CENTER,
                    'studentFeeIdIsNull' => true,
                    'createdOn' => strtotime(Student::CHANGE_EXAM_CENTER_START_DATE),
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        if (empty($model)) {
            return;
        }

        $model->student_fees_id = $params['studentFeeId'];
        $model->save(true, ['student_fees_id']);
    }

    public static function UpdateChangeExamCenterModel($params = [])
    {
        if (empty($params)) {
            return;
        }

        foreach ($params as $id) {
            $publicExamCenterChangeModel = \common\models\PublicExamCentreChange::find()->where(['id' => $id])->one();
            if (!empty($publicExamCenterChangeModel)) {
                $publicExamCenterChangeModel->requested_no_student = $publicExamCenterChangeModel->requested_no_student + 1;
                $publicExamCenterChangeModel->save(true, ['requested_no_student']);
            }
        }
    }

    public static function saveDiyvangInfo($params)
    {
        $model = new StudentEservice();
        $model->eservice_id = $params['eservice_id'];
        $model->student_id = $params['student_id'];
        $model->media_id = $params['media_id'];
        $model->comments = $params['comments'];
        $model->student_fees_id = $params['studentFeeId'];
        $model->created_by = $params['student_id'];
        $model->modified_by = $params['student_id'];
        $model->status = StudentEservice::IS_NOT_PROCESS;
        if ($model->save()) {
            $studentEserviceId = $model->id;
            self::generateRequestId($params['eservice_id'], $studentEserviceId);
        }
    }

    public static function addSubjects($subjectCode, $studentId)
    {
        $elegibilityCheck = self::isEligibleForAddSubjectOrToc($studentId, Eservice::ADD_SUBJECT);
        if(!$elegibilityCheck){
            throw new \components\exceptions\AppException("You are not Elegible!!", 403);
        }
        $data = array();
        $data['studentId'] = $studentId;
        $data['subjectCode'] = $subjectCode;
        if (empty($data['subjectCode'])) {
            throw new \components\exceptions\AppException("Subject not found!!", 403);
        }
        $studentSubjectModel = new StudentSubject();
        $studentSubjectModel->saveRecord($data);
    }
    
    public static function removeSubject($model, $studentId)
    {
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
           // 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $model->updated_details
        ];
        $studentSubject = StudentSubject::findByStudentId($studentId, $params);
       // print_r($model);exit;
        $model->comments = json_encode($studentSubject);
        $model->save();
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $model->updated_details
        ];
        $studentSubject = StudentSubject::findByStudentId($studentId, $params);
        $studentSubject->delete();
    }

    public static function changeSubjects($model, $studentId)
    {
       
        //Find Previous Subject and Update, if eligible for Change otherwise throws error
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $model->previous_details
        ];
        $studentSubject = StudentSubject::findByStudentId($studentId, $params);
        
        if (empty($studentSubject)) {
             throw new \components\exceptions\AppException("Previous Subject Details not exist!!", 403);
        }
        
        if ($studentSubject->result == StudentSubject::IS_RESULT_PASS) {
            throw new \components\exceptions\AppException("Not Eligible, Already passed the subject!!", 403);
        }

        if ($studentSubject->result == StudentSubject::IS_ATTEMPTED) {
            throw new \components\exceptions\AppException("Not Eligible, Applied for Exam!!", 403);
        }

        if ($studentSubject->result == StudentSubject::IS_BLOCKED) {
            throw new \components\exceptions\AppException("Not Eligible, Result Withheld!!", 403);
        }
        
        if ($studentSubject->result == StudentSubject::IS_RESULT_PASS || $studentSubject->result == StudentSubject::IS_ATTEMPTED) {
            throw new \components\exceptions\AppException("Not Eligible for change of Subject!!", 403);
        }
        
        $model->comments = json_encode($studentSubject);
        $model->save();
        if (!empty($studentSubject)) {
            $studentSubject->subject_code = $model->updated_details;
            $studentSubject->tma_marks = '';
            $studentSubject->tma_revised_marks = '';
            $studentSubject->tma_media_id = NULL;
            $studentSubject->tma_medium_code = NULL;
            $studentSubject->tma_received = StudentSubject::TMA_NOT_RECEIVE;
            $studentSubject->subject_expert_id = NULL;
            $studentSubject->subject_expert_detail_id = NULL;
            $studentSubject->tma_allocation_status = 0;
            $studentSubject->tma_evaluation_status = 0;
            $studentSubject->tma_comments = NULL;
            $studentSubject->tma_upload_date = NULL;
            $studentSubject->tma_reupload_date = NULL;
            $studentSubject->tma_q1_mark = NULL;
            $studentSubject->tma_q2_mark = NULL;
            $studentSubject->tma_q3_mark = NULL;
            $studentSubject->tma_q4_mark = NULL;
            $studentSubject->tma_q5_mark = NULL;
            $studentSubject->tma_q5_mark = NULL;
            $studentSubject->tma_allocated_date = NULL;
            $studentSubject->tma_evaluation_date = NULL;
            $studentSubject->tma_status = StudentSubject::TMA_STATUS_PENDING;
            $studentSubject->result = $studentSubject->result == StudentSubject::IS_APPLIED_FOR_CHANGE ? 0 : $studentSubject->result;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
    }

    public static function addTOCSubjects($model, $studentId)
    {
        $metaData = json_decode($model->comments);
        $student = \common\models\Student::findById($studentId, [
                    'resultFormat' => 'object'
        ]);

        self::isEligibleForAddSubjectOrToc($studentId, Eservice::ADD_TOC);

        if (isset($metaData->previous_board)) {
            $student->previous_board = $metaData->previous_board;
            $student->previous_year_of_passing = $metaData->previous_passing_year;
            $student->previous_roll_number = $metaData->previous_roll_number;
            $student->is_toc = 1;
            $student->save();
        }

        if (!empty($metaData->previous_subject)) {
            $params = [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'subjectCode' => $metaData->previous_subject
            ];
            $oldSubject = \common\models\StudentPreviousSubject::findByStudentId($student->id, $params);
            if (isset($oldSubject) && !empty($oldSubject)) {
                $oldSubject->delete();
            }
            $previousSubject = new \common\models\StudentPreviousSubject;
            $previousSubject->student_id = $studentId;
            $previousSubject->subject_code = $metaData->previous_subject;
            $previousSubject->subject_name = \common\models\Subject::getName($metaData->previous_subject);
            $previousSubject->is_transfer_of_credit = 1;
            $previousSubject->transfer_of_credit_thory_mark = $metaData->previous_theory;
            $previousSubject->transfer_of_credit_practical_mark = $metaData->previous_practical;
            $previousSubject->transfer_of_credit_status = StudentPreviousSubject::TOC_STATUS_APPLIED;
            $previousSubject->save();

            $studentSubject = new \common\models\StudentSubject;
            $studentSubject->student_id = $studentId;
            $studentSubject->subject_code = $metaData->previous_subject;
            $studentSubject->is_transfer_of_credit = 1;
            $studentSubject->transfer_of_credit_theory_mark = $metaData->previous_theory;
            $studentSubject->transfer_of_credit_practical_mark = $metaData->previous_practical;
            $studentSubject->transfer_of_credit_status = StudentSubject::TOC_STATUS_APPLIED;
            $studentSubject->course_group_id = 0;
            $studentSubject->save();
        }
        if (in_array($student->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE])) {
            $message = 'Send original failed marksheet along with the printed admission form to the concerned Regional Centre.';
        }
        else {
            $message = 'Send original failed marksheet along with the printed admission form to Online Cell, NIOS, Room No. 408, A-24-25, Institutional Area, Sector-62, NOIDA-201309, Uttar Pradesh';
        }
        \Yii::$app->sms->send($student->mobile_no, ['message' => $message]);
        \Yii::$app->email->sendTocApprovalEmail($student->email, $student->name, $message);
    }

    private static function sendReceiptEmail($studentEserviceId, $eserviceId)
    {
        if (in_array($eserviceId, array(Eservice::PASS_CERTIFICATE, Eservice::PROVISIONAL_CERTIFICATE, Eservice::MARK_SHEET, Eservice::MIGRATION_CERTIFICATE, Eservice::IDENTITY_CARD))) {
            if (\Yii::$app->id == "app-frontend") {
                Yii::$app->email->sendDuplicateDocumentSuccessEmail($studentEserviceId);
            }
            else {
                (new \components\EmailComponent)->sendDuplicateDocumentSuccessEmail($studentEserviceId);
            }
        }
        if (in_array($eserviceId, array(Eservice::NAME_CORRECTION,
                    Eservice::NAME_CHANGE,
                    Eservice::FATHER_NAME_CORRECTION,
                    Eservice::FATHER_NAME_CHANGE,
                    Eservice::MOTHER_NAME_CHANGE,
                    Eservice::MOTHER_NAME_CORRECTION,
                    Eservice::RELIGION_CHANGE,
                    Eservice::PREV_QUALIFICATION_CHANGE,
                    Eservice::GUARDIAN_NAME_CHANGE,
                    Eservice::GUARDIAN_NAME_CORRECTION,
                    Eservice::STUDY_MEDIUM_CHANGE,
                    Eservice::PHOTOGRAPH_CHANGE,
                    Eservice::DOB_CORRECTION,
                    Eservice::DOB_CHANGE,
                    Eservice::SOCIAL_CATEGORY_CHANGE,
                    Eservice::DISABILITY_CHANGE,
                    Eservice::REMOVE_SUBJECT,
                    Eservice::REMOVE_TOC))) {
            if (\Yii::$app->id == "app-frontend") {
                Yii::$app->email->sendCorrectionChangeSuccessEmail($studentEserviceId);
            }
            else {
                (new \components\EmailComponent)->sendCorrectionChangeSuccessEmail($studentEserviceId);
            }
        }
    }

    public static function getTransactionDetails($guid)
    {
        $params = [
            'selectCols' => array('student.name', 'student.enrollment_no', 'student.reference_no', 'student_eservice.updated_details', 'student_eservice.previous_details', 'student_eservice.id', 'student_eservice.request_id', 'student_eservice.delivery_mode', 'transaction.amount', 'transaction.created_on', 'transaction.gateway_id'
                , 'transaction.transaction_id', 'transaction.response', 'student_eservice.eservice_id', 'transaction.status', 'transaction.type', 'student_fee.module'),
            'guid' => $guid,
            'joinStudent' => TRUE,
            'joinStudentFee' => TRUE,
            'joinTransaction' => TRUE,
            'joinEservice' => TRUE,
            'limit' => 1,
            'resultCount' => caching\ModelCache::RETURN_ONE
        ];

        $result = self::findByParams($params);
        return $result;
    }

    public static function generateRequestId($eserviceId, $id)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        $year = date("y");
        $month = date("m");
        $day = date("d");
        $eserviceId = str_pad($eserviceId, 2, '0', STR_PAD_LEFT);
        $buildStr = $year . $month . $day . $eserviceId;
        try {
            $query = "UPDATE student_eservice AS s, (SELECT CONCAT('$buildStr', LPAD(IFNULL(SUBSTR(MAX(request_id), 9 , 4), 0)+1, 4, 0)) AS newRequestId FROM student_eservice WHERE LEFT(request_id, 8) = '{$buildStr}') as mu
                  SET s.request_id = mu.newRequestId WHERE s.id = $id";
            Yii::$app->db->createCommand($query)->execute();
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }

        return true;
    }

    public static function getStudentEservices($studentId)
    {
        $params = [
            'selectCols' => array('student_eservice.id', 'eservice.title', 'student_eservice.guid', 'student_eservice.request_id', 'student_eservice.student_fees_id', 'transaction.transaction_id', 'transaction.amount',
                'previous_details', 'updated_details', 'student_eservice.status'),
            'studentId' => $studentId,
            'joinStudentFee' => TRUE,
            'joinTransaction' => TRUE,
            'joinEservice' => TRUE,
            'limit' => 1000,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $studentEserviceModel = self::findByParams($params);
        return $studentEserviceModel;
    }

    public static function getStatus()
    {
        return [
            self::IS_NOT_PROCESS => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_REVERIFIED => 'Re-Verified',
            self::STATUS_FINALVERIFIED => 'Final Verified',
            self::STATUS_FORWARDED => 'Forwarded to DIR',
            self::STATUS_SUSPENDED => 'Suspended',
            self::STATUS_HIGHLIGHTED =>'Marked Master Name exists',
            self::STATUS_FORWARD_TO_COMPUTER_UNIT =>'Forwarded to Computer Unit'
        ];
    }

    public static function getMinDOBForBlock($blockCode, $academicYearCode, $courseCode)
    {
        $block_1_codes = array(\common\models\Block::STREAM_1BLOCK_1_CODE,
            \common\models\Block::STREAM_3BLOCK_1_CODE,
            \common\models\Block::STREAM_4BLOCK_1_CODE,
            \common\models\Block::STREAM_5BLOCK_1_CODE,
            \common\models\Block::STREAM_2_BLOCK);
//        if(in_array($courseCode, [Course::OBE_LEVEL_A, Course::OBE_LEVEL_B, Course::OBE_LEVEL_C])){
//            $courseCode = Course::SECONDARY;
//        }
        $block_2_codes = array(\common\models\Block::STREAM_1BLOCK_2_CODE,
            \common\models\Block::STREAM_3BLOCK_2_CODE,
            \common\models\Block::STREAM_4BLOCK_2_CODE);
        if (in_array($blockCode, $block_1_codes) && $courseCode == \common\models\Course::SECONDARY) {
            $dayMonth = \common\models\Block::BLOCK_1_DAYMONTH;
            $year = $academicYearCode - 14;
        }

        if (in_array($blockCode, $block_1_codes) && $courseCode == Course::OBE_LEVEL_A) {
            $dayMonth = \common\models\Block::BLOCK_1_DAYMONTH;
            $year = $academicYearCode - 8;
        }

        if (in_array($blockCode, $block_1_codes) && $courseCode == Course::OBE_LEVEL_B) {
            $dayMonth = \common\models\Block::BLOCK_1_DAYMONTH;
            $year = $academicYearCode - 10;
        }

        if (in_array($blockCode, $block_1_codes) && $courseCode == Course::OBE_LEVEL_C) {
            $dayMonth = \common\models\Block::BLOCK_1_DAYMONTH;
            $year = $academicYearCode - 13;
        }

        if (in_array($blockCode, $block_2_codes) && $courseCode == \common\models\Course::SECONDARY) {
            $dayMonth = \common\models\Block::BLOCK_2_DAYMONTH;
            $year = $academicYearCode - 13;
        }

        if (in_array($blockCode, $block_1_codes) && $courseCode == \common\models\Course::SENIOR_SECONDARY) {
            $dayMonth = \common\models\Block::BLOCK_1_DAYMONTH;
            $year = $academicYearCode - 15;
        }

        if (in_array($blockCode, $block_2_codes) && $courseCode == \common\models\Course::SENIOR_SECONDARY) {
            $dayMonth = \common\models\Block::BLOCK_2_DAYMONTH;
            $year = $academicYearCode - 14;
        }
        $dobDate = $dayMonth . "-" . $year;

        return $dobDate;
    }

    public static function getCategoryChangeFees($studentId, $newDetails)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        // Return Difference as 0 if Stream is not Stream 1
        if ($studentModel->stream_code != Stream::STREAM_1CODE) {
            return 0;
        }

        // Return Difference in Fees as 0 if new category is not GENERAL or OBC
        if (!in_array($newDetails, array(ListType::GENERAL_CATEGORY, ListType::OBC_CATEGORY))) {
            return 0;
        }

        // Return Difference in Fees as 0 if Previous category is  GENERAL or OBC
        if (in_array($studentModel->social_class_id, array(ListType::GENERAL_CATEGORY, ListType::OBC_CATEGORY))) {
            return 0;
        }

        // Return Difference in Fees as 0 if Subjects count less than 5, as part admission
        $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id);
        if (count($subjects) < 5) {
            return 0;
        }

        // Get Fees for the Student
        $fees = \common\models\Fee::findByKeys([
                    'academicYearCode' => $studentModel->academic_year_code,
                    'streamCode' => $studentModel->stream_code,
                    'courseCode' => $studentModel->course_code
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $type = FeeDetail::GEN_CATEGORY_FEMALE_FEE;
        if ($studentModel->gender == Student::GENDER_MALE) {
            $type = FeeDetail::GEN_CATEGORY_MALE_FEE;
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => $type
        ]);

        $feeDetailExempted = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => FeeDetail::EXEMPTED_CATEGORY_FEE
        ]);

        if (empty($feeDetail) || empty($feeDetailExempted)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $differenceFees = $feeDetail['amount'] - $feeDetailExempted['amount'];
        return $differenceFees;
    }

    public static function getDisabilityChangeFees($studentId, $newDetails)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        // Return Difference as 0 if Stream is not Stream 1
        if ($studentModel->stream_code != Stream::STREAM_1CODE) {
            return 0;
        }

        // Return Difference in Fees as 0 if new DISABILITY is not APPLICABLE
        if ($newDetails != ListType::DISABILITY_NOT_APPLICABLE) {
            return 0;
        }

        // Return Difference in Fees as 0 if Previous category is  GENERAL or OBC
        if (in_array($studentModel->disability_id, array(ListType::DISABILITY_NOT_APPLICABLE))) {
            return 0;
        }

        // Return Difference in Fees as 0 if Subjects count less than 5, as part admission
        $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id);
        if (count($subjects) < 5) {
            return 0;
        }

        // Get Fees for the Student
        $fees = \common\models\Fee::findByKeys([
                    'academicYearCode' => $studentModel->academic_year_code,
                    'streamCode' => $studentModel->stream_code,
                    'courseCode' => $studentModel->course_code
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $type = FeeDetail::GEN_CATEGORY_FEMALE_FEE;
        if ($studentModel->gender == Student::GENDER_MALE) {
            $type = FeeDetail::GEN_CATEGORY_MALE_FEE;
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => $type
        ]);

        $feeDetailExempted = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => FeeDetail::EXEMPTED_CATEGORY_FEE
        ]);

        if (empty($feeDetail) || empty($feeDetailExempted)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $differenceFees = $feeDetail['amount'] - $feeDetailExempted['amount'];
        return $differenceFees;
    }

    public static function getGenderChangeFees($studentId, $newDetails)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        // Return Difference as 0 if Stream is not Stream 1
        if ($studentModel->stream_code != Stream::STREAM_1CODE) {
            return 0;
        }

        // Return Difference in Fees as 0 if new Gender is not Male
        if ($newDetails != 'male') {
            return 0;
        }

        // Return Difference in Fees as 0 if Previous Gender is male
        if ($studentModel->gender == 'male') {
            return 0;
        }

        // Return Difference in Fees as 0 if Subjects count less than 5, as part admission
        $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id);
        if (count($subjects) < 5) {
            return 0;
        }

        // Get Fees for the Student
        $fees = \common\models\Fee::findByKeys([
                    'academicYearCode' => $studentModel->academic_year_code,
                    'streamCode' => $studentModel->stream_code,
                    'courseCode' => $studentModel->course_code
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => FeeDetail::GEN_CATEGORY_MALE_FEE
        ]);

        $feeDetailFemale = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'one',
                    'feeTypeId' => FeeDetail::GEN_CATEGORY_FEMALE_FEE
        ]);

        if (empty($feeDetail) || empty($feeDetailFemale)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $differenceFees = $feeDetail['amount'] - $feeDetailFemale['amount'];
        return $differenceFees;
    }

    public static function updateStudyCenter($model, $streamCode, $blockCode, $academicYear, $approve = true)
    {
        if ($approve) {
            // Update previous Study Center
            StudyCenterSeat::updateAll([
                'seats_consumed' => new \yii\db\Expression('seats_consumed-1'),
                    ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYear', [
                ':studyCenterId' => $model->previous_details,
                ':streamCode' => $streamCode,
                ':blockCode' => $blockCode,
                ':academicYear' => $academicYear
            ]);

            // Update New Study Center
            StudyCenterSeat::updateAll([
                'seats_consumed' => new \yii\db\Expression('seats_consumed+1'),
                'preference1' => new \yii\db\Expression('preference1-1')
                    ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYear', [
                ':studyCenterId' => $model->updated_details,
                ':streamCode' => $streamCode,
                ':blockCode' => $blockCode,
                ':academicYear' => $academicYear
            ]);
        }
        else {
            StudyCenterSeat::updateAll([
                'preference1' => new \yii\db\Expression('preference1-1')
                    ], 'study_center_id = :studyCenterId AND stream_code =:streamCode AND block_code =:blockCode AND academic_year_code =:academicYear', [
                ':studyCenterId' => $model->updated_details,
                ':streamCode' => $streamCode,
                ':blockCode' => $blockCode,
                ':academicYear' => $academicYear
            ]);
        }
    }

    public static function changeAddress($model, $studentId, $type)
    {
        $newDetails = json_decode($model->updated_details);
        if ($type == StudentAddress::TYPE_PERMANENT) {
            $address = StudentAddress::findByStudentId($studentId, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'addressType' => StudentAddress::TYPE_PERMANENT
            ]);
        }
        else {
            $address = StudentAddress::findByStudentId($studentId, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        'addressType' => StudentAddress::TYPE_CORRESPONDENCE
            ]);
        }
        if (empty($address)) {
            $address = new StudentAddress;
            $address->address_type = $type;
            $address->student_id = $studentId;
        }
        $address->state_code = $newDetails->state;
        $address->district_code = $newDetails->district;
        $address->village = $newDetails->village;
        $address->street = $newDetails->street;
        $address->house_number = $newDetails->house_no;
        $address->pincode = $newDetails->pincode;
        $address->telephone = $newDetails->telephone;
        $address->std_code = $newDetails->std_code;
        if($address->save()){
            $studentModal = Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);
            
            $studentModal->same_as_permanent_address = Student::NOT_SAME_AS_PERMANENT_ADDRESS;
            $studentModal->save();
        }
    }

    public static function getRequestYears()
    {
        $temp = array();
        $temp['2018'] = '2018';
        $temp['2019'] = '2019';
        return $temp;
    }

    public static function isEligibleForAddSubjectOrToc($studentId, $eserviceType)
    {
        $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($studentId);
        $tocSubjects = \common\models\StudentSubject::findByStudentId($studentId, array('isToc' => \common\models\StudentSubject::IS_TOC_YES, 'selectCols' => array('subject_code'), 'resultCount' => ModelCache::RETURN_ALL));

        $studentModel = \common\models\Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'selectCols' => array('id', 'previous_qualification_id', 'part_admission', 'course_code', 'previous_board', 'previous_qualification_status')
        ]);
        if (($studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_X && $studentModel->course_code == \common\models\Course::SECONDARY && $studentModel->previous_qualification_status == Student::PREVIOS_QUAL_STATUS_PASS) || ($studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_XII && $studentModel->course_code == \common\models\Course::SENIOR_SECONDARY && $studentModel->previous_qualification_status == Student::PREVIOS_QUAL_STATUS_PASS) || ($studentModel->previous_qualification_id == \common\models\ListType::PREV_QUAL_MORE_XII)) {
            $courseMaxSubjects = \common\models\Course::getCoursePartAdmissionMaxSubjects($studentModel->course_code);
        }
        else if ($studentModel->part_admission == \common\models\ListType::IS_PART_ADMISSION_YES) {
            $courseMaxSubjects = \common\models\Course::getCoursePartAdmissionMaxSubjects($studentModel->course_code);
        }
        else {
            $courseMaxSubjects = \common\models\Course::getCourseMaximumSubjects($studentModel->course_code);
        }
        $tocSubjectsCount = count($tocSubjects);
        $existingSubjectsCount = count($alreadyRegisteredSubjects);
        $totalSubjects = $existingSubjectsCount;
        if ($totalSubjects >= $courseMaxSubjects) {
            throw new \components\exceptions\AppException("Can't be approved as already applied for Maximum subjects !!", 403);
        }

        if ($eserviceType == Eservice::ADD_TOC) {
            if (isset($studentModel->previous_board)) {
                $board = Board::findByCode($studentModel->previous_board);
                if ($tocSubjectsCount >= $board['toc_subjects_limit']) {
                    throw new \components\exceptions\AppException('The Candidate is not eligible for TOC');
                }
            }
        }
        return true;
    }

    public static function checkPendingRequests($studentId, $eserviceId)
    {
        $params['studentId'] = $studentId;
        $params['eserviceId'] = $eserviceId;
        $params['requestStatus'] = StudentEservice::IS_NOT_PROCESS;
        $params['resultCount'] = ModelCache::RETURN_ALL;
        $result = self::findByParams($params);
        if (isset($result) && !empty($result)) {
            $pendingRequests = count($result);
            return $pendingRequests;
        }
        return 0;
    }

    public static function addStudentWriter($model)
    {
        $metaData = json_decode($model->comments);
        $temp['name'] = $metaData->name;
        $temp['fatherName'] = $metaData->father_name;
        $temp['motherName'] = $metaData->mother_name;
        $temp['studentId'] = $model->student_id;
        $temp['studentEserviceId'] = $model->id;
        $temp['dob'] = $metaData->date_of_birth;
        $temp['academicQualification'] = $metaData->academic_qualification;
        $temp['gender'] = $metaData->gender;
        $temp['photo'] = $metaData->photo;
        $temp['aadharDocument'] = $metaData->aadhar;
        $sw = new StudentWriter;
        $sw->saveRecord($temp);
    }

    public static function autoApproveEservices($studentId, $params)
    {

        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                        //'selectCols' => ['id', 'guid']
        ]);

        if ($params['eserviceId'] == Eservice::GENDER_CHANGE) {
            $studentModel->gender = $params['updatedDetails'];
            $studentModel->modified_by = User::ADMIN_USER_ID;
            $studentModel->save();
        }

        if ($params['eserviceId'] == Eservice::RELIGION_CHANGE) {
            $studentModel->religion_id = $params['updatedDetails'];
            $studentModel->modified_by = User::ADMIN_USER_ID;
            $studentModel->save();
        }

        if ($params['eserviceId'] == Eservice::ADD_SUBJECT) {
            self::addSubjects($params['updatedDetails'], $studentId);
        }

        if ($params['eserviceId'] == Eservice::CHANGE_MOBILE_NUMBER) {
            //$mobileType = $params['comments'];
            StudentEservice::checkMobileValidation($params['updatedDetails']);
            $oldMobile = $studentModel->mobile_no;
            $newMobile = $params['updatedDetails'];
            $studentModel->mobile_no = $newMobile;
            $studentModel->alternate_mobile = $oldMobile;
            $studentModel->modified_by = User::ADMIN_USER_ID;
            $studentModel->save();
        }
    }

    public static function checkDuplicateDocumentValidation($studentId, $eserviceId)
    {
        if ($eserviceId == Eservice::MARK_SHEET) {
            $subjectParams = [
                'orderBy' => ['student_subject.subject_code' => SORT_ASC],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                'notToc' => 1,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'countOnly' => TRUE,
                'resultDeclared' => TRUE
            ];
            $studentSubjects = StudentSubject::findByStudentId($studentId, $subjectParams);
            if ($studentSubjects >= 1) {
                return true;
            }
            else {
                return false;
            }
        }

        /* if($eserviceId == Eservice::PASS_CERTIFICATE){
          $subjectParams = [
          'orderBy' => ['student_subject.subject_code' => SORT_ASC],
          'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
          'notToc' => 1,
          'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
          'countOnly' => TRUE,
          'resultStatus' => StudentSubject::IS_RESULT_PASS
          ];
          $studentSubjects = StudentSubject::findByStudentId($studentId, $subjectParams);

          $subjectParams = [
          'orderBy' => ['student_subject.subject_code' => SORT_ASC],
          'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
          'notToc' => 1,
          'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
          'countOnly' => TRUE,
          'tocStatus' => StudentSubject::TOC_STATUS_APPROVED
          ];

          $tocSubjects = StudentSubject::findByStudentId($studentId, $subjectParams);

          if($studentSubjects + $tocSubjects  >= 5){
          return true;
          }else{
          return false;
          }
          } */
        if ($eserviceId == Eservice::MIGRATION_CERTIFICATE || $eserviceId == Eservice::PASS_CERTIFICATE || $eserviceId == Eservice::PROVISIONAL_CERTIFICATE) {
            $studentModel = Student::findById($studentId, [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                            //'selectCols' => ['id', 'guid']
            ]);

            if ($studentModel->is_result != Student::IS_RESULT_PASS) {
                return false;
            }
        }

        if ($eserviceId == Eservice::ORIGINAL_MARKSHEET_PART_ADMISSION) {
            $subjectParams = [
                'orderBy' => ['student_subject.subject_code' => SORT_ASC],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                'isToc' => StudentSubject::IS_TOC_YES,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'countOnly' => TRUE,
            ];
            $tocSubjects = StudentSubject::findByStudentId($studentId, $subjectParams);
            if ($tocSubjects >= 1) {
                return false;
            }
            $subjectParams = [
                'orderBy' => ['student_subject.subject_code' => SORT_ASC],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                'isToc' => StudentSubject::IS_TOC_NO,
            ];
            $mainSubjects = StudentSubject::findByStudentId($studentId, $subjectParams);
            if (count($mainSubjects) >= 5) {
                return false;
            }
            foreach ($mainSubjects as $key => $subject) {
                if ($subject['result'] != StudentSubject::IS_RESULT_PASS) {
                    return false;
                }
            }
        }
        return true;
    }

    public static function checkOnceApprovedRequest($studentId, $eserviceId)
    {
        $params['studentId'] = $studentId;
        $params['eserviceId'] = $eserviceId;
//        $params['inRequestStatus'] = [
//                StudentEservice::STATUS_APPROVED,
//                //StudentEservice::STATUS_REJECTED
//            ];
        $params['requestStatus'] = StudentEservice::STATUS_APPROVED;
        $params['resultCount'] = ModelCache::RETURN_ALL;
        $params['countOnly'] = TRUE;
        $result = self::findByParams($params);
        return $result;
    }

    public static function checkBoardChange($studentId, $boardCode)
    {
        $tocSubjects = \common\models\StudentSubject::findByStudentId($studentId, array('isToc' => \common\models\StudentSubject::IS_TOC_YES, 'selectCols' => array('subject_code'), 'resultCount' => ModelCache::RETURN_ALL));
        $board = \common\models\Board::findByCode($boardCode);
        $maxToc = $board['toc_subjects_limit'];
        if (count($tocSubjects) > $maxToc) {
            return FALSE;
        }
        return TRUE;
    }

    public static function checkStudyMediumChange($studentId, $studyMediumId)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'selectCols' => ['id', 'guid', 'study_center_id']
        ]);

        $studyCenterId = $studentModel->study_center_id;
        $studyMediums = StudyCenterMedium::findByStudyCenterId($studyCenterId, ['resultCount' => caching\ModelCache::RETURN_ALL]);
        foreach ($studyMediums as $key => $val) {
            $list[] = $val['study_medium_code'];
        }
        if (in_array($studyMediumId, $list)) {
            return TRUE;
        }
        return FALSE;
    }

    public static function checkStudyCenterChange($studentId, $studyCenterId)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'selectCols' => ['id', 'guid', 'medium_code', 'is_special_category', 'stream_code']
        ]);

        $studyCenterModel = StudyCenter::findById($studyCenterId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'selectCols' => ['id', 'guid', 'category', 'study_center_type']]);


        $studyMediumId = $studentModel->medium_code;
        $studyMediums = StudyCenterMedium::findByStudyCenterId($studyCenterId, ['resultCount' => caching\ModelCache::RETURN_ALL]);
        foreach ($studyMediums as $key => $val) {
            $list[] = $val['study_medium_code'];
        }
        $studentCategory = $studentModel->is_special_category;
        $studyCenterType = $studyCenterModel->study_center_type;
        $studyCenterCategory = $studyCenterModel->category;
        $streamCode = $studentModel->stream_code;
        if (!isset($studyMediumId)) {
            //print_r('testCase1');die;
            if (self::_studyCenterAdditionalValidation($studentCategory, $studyCenterType, $studyCenterCategory,$streamCode )) {
                return TRUE;
            }
        }
        if (in_array($studyMediumId, $list)) {
            //print_r('testCase2');die;
            if (self::_studyCenterAdditionalValidation($studentCategory, $studyCenterType, $studyCenterCategory, $streamCode)) {
                return TRUE ;
            }
        }

        return FALSE;
    }

    private static function _studyCenterAdditionalValidation($studentCategory, $studyCenterType, $studyCenterCategory, $streamCode)
    {
        
        // Jail to Jail Only
        if ($studentCategory == Student::SPECIAL_CATEGORY_JAIL && $studyCenterType == StudyCenter::TYPE_IS_JAIL) {
            return TRUE;
        }

        //SPQEM to SPQEM
        if ($studentCategory == Student::SPECIAL_CATEGORY_SPQEM && $studyCenterType == StudyCenter::TYPE_IS_SPQEM) {
            return TRUE;
        }

        //Nepia to Nepia
        if ($studentCategory == Student::SPECIAL_CATEGORY_NEPIA && $studyCenterType == StudyCenter::TYPE_IS_ARMY) {
            return TRUE;
        }

        if ($studentCategory == Student::SPECIAL_CATEGORY_GENERAL && ($studyCenterType == StudyCenter::TYPE_IS_DISABLED || $studyCenterType == 0)) {
            return TRUE;
        }
        
        //OBE TO OBE
        if ($streamCode == Stream::STREAM_5CODE && $studyCenterCategory == StudyCenter::CATEGORY_OBE) {
            return TRUE;
        }

        

        return FALSE;
    }

    public static function checkMobileValidation($mobileNo)
    {
        $studentCount = \common\models\Student::findByMobileNo($mobileNo, [
                        'countOnly' => 1,
                        'resultCount' => 'all'
            ]);
//        if ($mobileType == Eservice::MOBILE_TYPE_PRIMARY) {
//            $studentCount = \common\models\Student::findByMobileNo($mobileNo, [
//                        'countOnly' => 1,
//                        'resultCount' => 'all'
//            ]);
//        }
//        else {
//            $studentCount = \common\models\Student::findByAlernateMobile($mobileNo, [
//                        'countOnly' => 1,
//                        'resultCount' => 'all'
//            ]);
//        }

        if ($studentCount >= 3) {
            throw new \components\exceptions\AppException('Mobile No already registered for 3 times !!', 404);
        }
    }

    public static function allocateStudyCenter($model, $studentId)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($studentModel->stream_code == \common\models\Stream::STREAM_1CODE) {
            $streamCode = $studentModel->stream_code;
            $blockCode = $studentModel->block_code;
            $academicYear = $studentModel->academic_year_code;
            $activeBlock = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
            $activeAcademicYear = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
            // Updates Study center seats if belong to current block and academic year
            if ($activeBlock == \common\models\Block::STREAM_1BLOCK_1_CODE) {
                if (($blockCode == \common\models\Block::STREAM_1BLOCK_1_CODE && $academicYear == $activeAcademicYear) || ($blockCode == \common\models\Block::STREAM_1BLOCK_2_CODE && $academicYear == ($activeAcademicYear - 1))) {
                    StudentEservice::updateStudyCenter($model, $streamCode, $blockCode, $academicYear, true);
                }
            }

            if ($activeBlock == \common\models\Block::STREAM_1BLOCK_2_CODE) {
                if (($blockCode == \common\models\Block::STREAM_1BLOCK_1_CODE && $academicYear == $activeAcademicYear) || ($blockCode == \common\models\Block::STREAM_1BLOCK_2_CODE && $academicYear == $activeAcademicYear)) {
                    StudentEservice::updateStudyCenter($model, $streamCode, $blockCode, $academicYear, true);
                }
            }
        }
        $params['selectCols'] = array('id', 'regional_center_code');
        $studyCenterModel = \common\models\StudyCenter::findById($model->updated_details, $params);
        $studentModel->regional_code = $studyCenterModel['regional_center_code'];
        $studentModel->study_center_id = $model->updated_details;
        $studentModel->save();
    }

    public static function getExamCenterName($examCenterId, $params = [])
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => Yii::$app->params['exam.centre.details'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "exam_center_id={$examCenterId}",
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            if (!empty($response)) {
                $response = \yii\helpers\Json::decode($response);
                return $response['data'];
            }
            return 'Center Not found';
        }
    }

    public static function getStudentGraphData($params = [])
    {
        $queryParams = [
            'selectCols' => [new \yii\db\Expression("COUNT(student_eservice.id) AS total, FROM_UNIXTIME(student_eservice.created_on, '%Y-%m-%d') AS createdDate")]
        ];

        return self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }
    public static function getDeliveryType() {
        return [
            self::DELIVERY_BY_HAND => 'By Hand',
            self::DELIVERY_BY_POST => 'By Post',
        ];
    }

}
