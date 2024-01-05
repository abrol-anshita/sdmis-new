<?php

namespace common\models;

use Yii;
use common\models\base\StudentResultCorrection as BaseStudentResultCorrection;
use common\models\caching\ModelCache;

class StudentResultCorrection extends BaseStudentResultCorrection
{
    const IS_NOT_PROCESS = 0;
    const STATUS_VERIFIED = 1;
    const STATUS_FORWARDED = 2;
    const STATUS_VERIFIED_BY_SE = 3 ;
    const STATUS_ASSIGNED = 4;
    const DOC_REQUIRED = 5;
    const STATUS_REJECTED = 6;
    const STATUS_CLOSED = 7;
   
    
    public $assessment_type;
    public $is_forward;

    /**
     * @inheritdoc
     */
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['verified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['verified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['previous_details', 'updated_details', 'comments', 'request_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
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
        
        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }
        
        if (isset($params['examBlock'])) {
            $modelAQ->andWhere($tableName . '.exam_block =:examBlock', [':examBlock' => $params['examBlock']]);
        }
        
        if (isset($params['userId'])) {
            $modelAQ->andWhere($tableName . '.assigned_user_id =:userId', [':userId' => $params['userId']]);
        }
        
        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['resultCorrectionId'])) {
            $modelAQ->andWhere($tableName . '.result_correction_id =:resultCorrectionId', [':resultCorrectionId' => $params['resultCorrectionId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['joinSubject'])) {
            $modelAQ->innerJoin('subject', 'subject.code = student_result_correction.subject_code');
        }
        
        if (isset($params['mappedCode'])) {
            $modelAQ->andWhere($tableName . '.mapped_centre_code =:mappedCode', [':mappedCode' => $params['mappedCode']]);
        }
        
        if (isset($params['joinRegional'])) {
            $modelAQ->innerJoin('regional', 'regional.code = student_result_correction.mapped_centre_code');
        }
        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fee_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }

        if (isset($params['requestStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:requestStatus', [':requestStatus' => $params['requestStatus']]);
        }

        if (isset($params['inRequestStatus'])) {
            $modelAQ->andWhere(['IN', $tableName . '.status', $params['inRequestStatus']]);
        }

        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = student_result_correction.student_id');
        }

        if (isset($params['joinResultCorrection'])) {
            $modelAQ->innerJoin('result_correction', 'result_correction.id = student_result_correction.result_correction_id');
        }

        if (isset($params['updatedDetails'])) {
            $modelAQ->andWhere($tableName . '.updated_details =:updatedDetails', [':updatedDetails' => $params['updatedDetails']]);
        }

        if (isset($params['createdOn'])) {
            $modelAQ->andWhere($tableName . '.created_on >=:createdOn', [':createdOn' => $params['createdOn']]);
        }

        if (isset($params['studentFeeIdIsNull'])) {
            $modelAQ->andWhere($tableName . '.student_fee_id IS NULL');
        }
        if (isset($params['joinStudentFee'])) {
            $modelAQ->innerJoin('student_fee', 'student_fee.id = student_result_correction.student_fee_id');
            //$modelAQ->andWhere('student_fee.module = :module', [':module' => StudentFee::MODULE_RESULT_CORRECTION]);
            if (isset($params['joinTransaction'])) {
                $modelAQ->innerJoin('transaction', 'transaction.student_fees_id = student_result_correction.student_fee_id');
            }
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
       // print_r($rawSql);exit;
        if ($rawSql == 'SELECT `student_result_correction`.* FROM `student_result_correction`') {
            throw new \components\exceptions\AppException('Student Result Correction Model parameter empty case.');
        }

//       echo $modelAQ->createCommand()->rawSql; die;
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
    
    public static function findByUserId($userId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function getStatus()
    {
        return [
            self::IS_NOT_PROCESS => 'Pending',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_FORWARDED => 'Forwarded to Spot Evaluation',
            self::STATUS_VERIFIED_BY_SE => 'Verified by Spot Evaluation',
            self::STATUS_ASSIGNED => 'Assigned to RC Cell Staff',
            self::DOC_REQUIRED => 'Doc Required',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_CLOSED => 'Closed'
        ];
        
    
    }
    public static function getStatusForIndex()
    {
        return [
            self::IS_NOT_PROCESS => '<div class="badge badge-danger">Pending</div>',
            self::STATUS_VERIFIED => '<div class="badge badge-primary">Verified</div>',
            self::STATUS_FORWARDED => '<div class="badge badge-secondary">Forwarded to Spot Evaluation</div>',
            self::STATUS_VERIFIED_BY_SE => '<div class="badge badge-primary">Verified by Spot Evaluation</div>',
            self::STATUS_ASSIGNED => '<div class="badge badge-primary">Assigned to RC Cell Staff</div>',
            self::DOC_REQUIRED => '<div class="badge badge-warning">Doc Required</div>',
            self::STATUS_REJECTED => '<div class="badge badge-danger">Rejected</div>',
            self::STATUS_CLOSED => '<div class="badge badge-success">Closed</div>'
        ];
        
    
    }
    
    /**
     * called after successful payment of result correction
     * to perform post payment steps
     * @param type $params
     * @throws \components\exceptions\AppException
     */
    public static function processAfterResultCorrectionPayment($params)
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
                    $resultCorrectionId = $val->result_correction_id;
                    $model = new StudentResultCorrection();
                    $model->result_correction_id = $val->result_correction_id;
                    $model->student_id = $val->student_id;
                    $model->subject_code = $val->subject_code;
                    $model->updated_details = isset($val->updated_details) ? $val->updated_details : '';
                    $model->previous_details = isset($val->previous_details) ? $val->previous_details : '';
                    $model->comments = isset($val->comments) ? $val->comments : '';
                    $model->student_fee_id = $studentFeeId;
                    $model->created_by = $studentId;
                    $model->status = $status;
                    $model->exam_year = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
                    $model->exam_block = \common\models\Block::BLOCK_2CODE;
                    $existSameEntry = self::findByStudentId($studentId, [
                                'resultCorrectionId' => $val->result_correction_id,
                                'studentFeeId' => $studentFeeId,
                                'subjectCode' => $val->subject_code,
                                'existOnly' => true
                    ]);
                    if ($existSameEntry) {
                        return false;
                    }
                    if ($model->save()) {
                        $studentResultCorrectionId = $model->id;
                        self::generateRequestId($val->result_correction_id, $studentResultCorrectionId);
                        self::sendReceiptEmail($studentResultCorrectionId, $val->result_correction_id);
                    }
                }
                catch (\Exception $ex) {
                    return false;
                }
            }
        }
    }
    
    public static function generateRequestId($resultCorrectionId, $id)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        $year = date("y");
        $month = date("m");
        $day = date("d");
        $resultCorrectionId = str_pad($resultCorrectionId, 2, '0', STR_PAD_LEFT);
        $buildStr = $year . $month . $day . $resultCorrectionId;
        try {
            $query = "UPDATE student_result_correction AS s, (SELECT CONCAT('$buildStr', LPAD(IFNULL(SUBSTR(MAX(request_id), 9 , 4), 0)+1, 4, 0)) AS newRequestId FROM student_result_correction WHERE LEFT(request_id, 8) = '{$buildStr}') as mu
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
    
    private static function sendReceiptEmail($studentResultCorrectionId, $resultCorrectionId)
    {
        if (\Yii::$app->id == "app-frontend") {
            Yii::$app->email->sendResultCorrectionChangeSuccessEmail($studentResultCorrectionId);
        }
        else {
            (new \components\EmailComponent)->sendResultCorrectionChangeSuccessEmail($studentResultCorrectionId);
        }
    }
    
    public static function getStudentResultCorrection($studentId)
    {
        $params = [
            'selectCols' => array('student_result_correction.id', 'student_result_correction.guid','student_result_correction.subject_code','subject.name', 'student_result_correction.request_id','student_result_correction.created_on', 'result_correction.title', 'student_result_correction.student_fee_id', 'transaction.transaction_id', 'transaction.amount',
                'previous_details', 'updated_details', 'student_result_correction.status', 'student_result_correction.comments'),
            'studentId' => $studentId,
            'joinStudentFee' => TRUE,            
            'joinTransaction' => TRUE,
            'joinResultCorrection' => TRUE,
            'joinSubject' => TRUE,
            'limit' => 1000,
            'resultCount' => caching\ModelCache::RETURN_ALL
        ];

        $studentResultCorrectionModel = self::findByParams($params);
        
        return $studentResultCorrectionModel;
    }
    
    public static function getTransactionDetails($guid)
    {
        $params = [
            'selectCols' => array('student.name', 'student.enrollment_no', 'student.reference_no','student_result_correction.subject_code','subject.name', 'student_result_correction.updated_details', 'student_result_correction.previous_details', 'student_result_correction.id', 'student_result_correction.request_id', 'transaction.amount', 'transaction.created_on', 'transaction.gateway_id'
                , 'transaction.transaction_id', 'transaction.response', 'student_result_correction.result_correction_id', 'transaction.status', 'transaction.type', 'student_fee.module','result_correction.title'),
            'guid' => $guid,
            'joinStudent' => TRUE,
            'joinStudentFee' => TRUE,
            'joinTransaction' => TRUE,
            'joinResultCorrection' => TRUE,
            'joinSubject' => TRUE,
            'limit' => 1,
            'resultCount' => caching\ModelCache::RETURN_ONE
        ];

        $result = self::findByParams($params);
        return $result;
    }
    
    public function saveNotification($data)
    {
        try {
            $model = new StudentResultCorrection;
            $model->setAttributes($data);
            if ($model->save()) {
                return $model->id;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }
}
