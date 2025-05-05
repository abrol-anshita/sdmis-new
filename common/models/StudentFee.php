<?php

namespace common\models;

use common\models\base\StudentFee as BaseStudentFee;
use common\models\caching\ModelCache;
use common\models\FeeDetail;
use common\models\Stream;
use common\models\Student;
use common\models\StudentSubjectRecheck;
use common\models\ListType;
use components\exceptions\AppException;
use Yii;

class StudentFee extends BaseStudentFee
{
    const MODULE_REGISTRATION = 'REGISTRATION';
    const MODULE_SHORT_FEE = 'SHORT_FEE';
    const MODULE_E_SERVICES = 'E_SERVICES';
    const MODULE_RE_APPEAR = 'RE_APPEAR';
    const MODULE_ONDEMAND_BOOK = 'ONDEMAND_BOOK';
    const MODULE_EXAM_FEE = 'EXAM_FEE';
    const MODULE_RECHECK_FEE = 'RECHECK_FEE';
    const MODULE_TMA_FEE = 'TMA_FEE';
    const BULK_PAYMENT = 'BULK_PAYMENT';
    const BULK_PAYMENT_EXAM_FEE = 'BULK_PAYMENT_EXAM_FEE';
    const MODULE_VIRTUAL_REGISTRATION = 'VIRTUAL_REGISTRATION';
    const MODULE_RESULT_CORRECTION = 'RESULT_CORRECTION';

    const STATUS_PAID = 1;
    const STATUS_UNPAID = 0;
    const PAYMENT_MODE_UBI = 'UBI';
    const PAYMENT_MODE_IDBI = 'IDBI';
    const PAYMENT_MODE_ICICI = 'ICICI';
    const PAYMENT_MODE_HDFC = 'HDFC';
    const PAYMENT_MODE_IHDFC = 'IHDFC';
    const PAYMENT_MODE_SYNDICATE = 'SYNDICATE';
    const PAYMENT_MODE_CSC_WALLET = 'CSC';
    const PAYMENT_MODE_BOI = 'BOI';
    const PAYMENT_MODE_CCAVENUE = 'CCAVENUE';

    public $enrollment_no;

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
                'attributes' => ['module', 'other_details','academic_year_code','admission_type','stream_code','total_fee','status'],
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'module' => 'cleanEncodeUTF8',
                        'other_details' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'admission_type' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'total_fee' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'module' => 'cleanEncodeUTF8',
                        'other_details' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'admission_type' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'total_fee' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                ],
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {            
            if (is_array($params['id'])) {
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['studentId'])) {
            if (is_array($params['studentId'])) {
                $modelAQ->andWhere(['IN', $tableName . '.student_id', $params['studentId']]);
            } else {
                $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
            }
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['module'])) {
            $modelAQ->andWhere($tableName . '.module =:module', [':module' => $params['module']]);
        }
        if (isset($params['inModule'])) {
            $modelAQ->andWhere(['IN', $tableName . '.module', $params['inModule']]);
        }

        if (isset($params['joinTransactionTable'])) {
            $modelAQ->innerJoin('transaction', 'transaction.student_fees_id = ' . $tableName . '.id');
        }

        if (isset($params['transactionStatus'])) {
            $modelAQ->andWhere('transaction.status = :transactionStatus', [':transactionStatus' => $params['transactionStatus']]);
        }

        if (isset($params['transactionIsConsumend'])) {
            $modelAQ->andWhere('transaction.is_consumed = :transactionIsConsumend', [':transactionIsConsumend' => $params['transactionIsConsumend']]);
        }

        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
        }
        if (isset($params['accountHead'])) {
            $modelAQ->andWhere($tableName . '.account_head =:accountHead', [':accountHead' => $params['accountHead']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        if (isset($params['accountSubHead'])) {
            $modelAQ->andWhere($tableName . '.account_sub_head =:accountSubHead', [':accountSubHead' => $params['accountSubHead']]);
        }
        if (isset($params['createdOn'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', $params['createdOn']]);
        }

        if (isset($params['isFaExam'])) {
            $modelAQ->andWhere($tableName.'.other_details->"$.isFaExam" =:isFaExam', [':isFaExam' => $params['isFaExam']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if ($rawSql == 'SELECT `student_fee`.* FROM `student_fee`') {
            throw new \components\exceptions\AppException('Student Fee Model parameter empty case.');
        }
        if($rawSql == 'SELECT `student_fee`.* FROM `student_fee` WHERE (student_fee.module ="SHORT_FEE") AND (student_fee.status =0)'){
             throw new \components\exceptions\AppException('Student Short Fee Model parameter empty case.');
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByAccountHeadCode($accountHead, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['accountHead' => $accountHead], $params));
    }

    public static function checkStudentFeeStatus($params)
    {
        $queryParams =[
            'module' => $params['module'],
            'payStatus' => self::STATUS_PAID,
            'joinTransactionTable' => true,
            'transactionStatus' => Transaction::TYPE_STATUS_PAID,
            'transactionIsConsumend' => Transaction::IS_CONSUMED_YES,
        ];
        if(isset($params['isFa'])){
            $queryParams['isFaExam'] = $params['isFa'];
        }
        $studentFeeModel = self::findByStudentId($params['studentId'],$queryParams );

        if (empty($studentFeeModel)) {
            return false;
        }
        if ($studentFeeModel['status'] == self::STATUS_PAID) {
            return true;
        }
        return false;
    }

    public static function calculateLateDays($studentId)
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $days = 0;
        $blockDateModel = \common\models\BlockDate::findByBlockCode($studentModel->block_code, [
            'streamCode' => $studentModel->stream_code,
            'academicYearCode' => $studentModel->academic_year_code,
        ]);

        if (empty($blockDateModel)) {
            throw new \components\exceptions\AppException('Block date data not found');
        }

        //Return late days = 0 if permanent and correspondance state are Kerala
//        if ($studentModel->state_code == \common\models\location\State::KERALA_STATE && $studentModel->cros_state_code == \common\models\location\State::KERALA_STATE) {
//            return $days;
//        }

        $currentDateTimestamp = time();
        $endDateTimestamp = strtotime($blockDateModel['end_date']);

        $endDate = date('Y-m-d H:i:s', $endDateTimestamp);
        $currentDate = date('Y-m-d H:i:s', $currentDateTimestamp);

        $earlier = new \DateTime($endDate);
        $later = new \DateTime($currentDate);

        if ($later < $earlier) {
            return $days;
        }

        $days = (int) $later->diff($earlier)->format("%a");

        return $days;
    }

    public static function calculateStudentFees($studentId)
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        // check last payment date
        if(!\common\models\BlockDate::isEligibleForPayment($studentId)){
            throw new AppException('Payment for Stream-'.$studentModel->stream_code. ', Block-'. substr($studentModel->block_code, -1) . ' and Academic Year-'. $studentModel->academic_year_code .' has been closed !!');
        }

        $feeParams = [
            'academicYearCode' => $studentModel->academic_year_code,
            'streamCode' => $studentModel->stream_code,
            'courseCode' => $studentModel->course_code,
            'blockCode' => $studentModel->block_code,
            'categoryId' => 0
        ];
        if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            if ($studentModel->course_code == Course::SECONDARY) {
                $streamCode = Stream::STREAM_3CODE;
            } else {
                $streamCode = Stream::STREAM_4CODE;
            }
            $feeParams = [
                'academicYearCode' => $studentModel->academic_year_code,
                'streamCode' => $streamCode,
                'courseCode' => $studentModel->course_code,
                'admissionType' => $studentModel->admission_type,
                'blockCode' => $studentModel->block_code,
                'categoryId' => 0
            ];
        }
        if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_OOSC) {
            $feeParams = [
                'academicYearCode' => $studentModel->academic_year_code,
                'streamCode' => $studentModel->stream_code,
                'courseCode' => $studentModel->course_code,
                'admissionType' => $studentModel->admission_type,
                'categoryId' => $studentModel->is_special_category,
                'blockCode' => $studentModel->block_code
            ];
        }
        $fees = \common\models\Fee::findByKeys($feeParams);
       //print_r($fees);exit;
        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
            'resultCount' => 'all',
             'joinFee' => true,
             'orderBy' =>'id'
        ]);

       // echo '<pre>'; print_r($feeDetail);die;

        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id, [
            'notToc' => 1,
        ]);
        $practicalSubjects = \common\models\StudentSubject::getStudentPracticalSubject($studentModel->id, [
            'notToc' => 1,
        ]);

        $previousSubjects = \common\models\StudentPreviousSubject::findByKeys($studentModel->id, [
            'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
            'resultCount' => 'all',
            'isToc' => 0,
        ]);
        $previousTocSubjects = \common\models\StudentPreviousSubject::findByKeys($studentModel->id, [
            'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
            'resultCount' => 'all',
            'isToc' => 1,
        ]);

        $onDemandSubjects = \common\models\StudentExamOndemand::findByStudentId($studentModel->id, [
            'resultCount' => 'all',
        ]);

        $query = "select student_exam_ondemand.exam_center_code, regional_code from student_exam_ondemand
                    inner join exam_center on exam_center.code = student_exam_ondemand.exam_center_code
                     where student_id = {$studentModel->id}"." group by regional_code order by id desc";
        
        $rcDetail = Yii::$app->db->createCommand($query)->queryAll();
        $rcChangeCount = 0;
        if (!empty($rcDetail)) {
            $rcChangeCount = count($rcDetail);
        }

        if (empty($subjects)) {
            throw new \components\exceptions\AppException('Subjects Not found !!');
        }
        $mainSubjectsCount = count($subjects);
        $previousSubjectsCount = count($previousSubjects);
        $previousTocSubjectsCount = count($previousTocSubjects);
        $practicalSubjectsCount = count($practicalSubjects);
        $changeSubjectCount = count(array_diff_key($subjects, $previousSubjects));
        $additionalSubjectCount = $mainSubjectsCount - 5;
        $totalSubjectCount = $mainSubjectsCount + $previousTocSubjectsCount;
        $onDemandSubjectsCount = count($onDemandSubjects);
        $lateDays = self::calculateLateDays($studentId);
        $countExamCenterChange = 0;
        $list = [];
        $totalFees = 0;
        $lateFees = 0;
        if (!empty($onDemandSubjects)) {
            $examcenters = \yii\helpers\ArrayHelper::getColumn($onDemandSubjects, 'exam_center_code');
            $uniqueExamCenters = array_unique($examcenters);
            $countExamCenterChange = count($uniqueExamCenters) - 1;
        }
        $countExamCenterChange = 0;
        if ($studentModel->stream_code >= Stream::STREAM_3CODE && $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $changeSubjectCount = 0;
        }
        if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
            $changeSubjectCount = 0;
        }

        if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_OOSC) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type'] == FeeDetail::TYPE_OOSC_REGISTRATION_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
            }
            $list['totalFees'] = $totalFees;
            return self::addFees($list, $studentModel);
        }
        elseif ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY ||
              $studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY || $studentModel->is_special_category ==Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type'] == FeeDetail::TYPE_AGNIVEER_REGISTRATION_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
            }
            $list['totalFees'] = $totalFees;
            return self::addFees($list, $studentModel);
        }
        elseif ($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_NO) {
            if ($studentModel->part_admission == Student::IS_PART_ADMISSION_YES || $mainSubjectsCount < 5) {
                foreach ($feeDetail as $value) {
                    if ($value['fee_type'] == FeeDetail::PART_ADMISSION_REGISTRATION_FEE_PER_SUBJECT) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::COST_OF_COURSE_MATERIAL_PER_SUBJECT
                        && $studentModel->is_special_category !== Student::SPECIAL_CATEGORY_ITI) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::TOC_FEE_PER_SUBJECT && $previousTocSubjectsCount > 0) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $previousTocSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                        $list[$value['fee_type']][] = $amount = $value['amount'];
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = 1;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::PUBLIC_EXAM_FEE_PER_SUBJECT
                        && $studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::PUBLIC_EXAM_PRACTICAL_FEE_PER_SUBJECT && $practicalSubjectsCount > 0
                        && $studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $practicalSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $practicalSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type'] == FeeDetail::LATE_FEE && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                        if ($lateFees === 0) {
                            $list[$value['fee_type']][] = $amount = $value['amount'];
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = 1;
                            $totalFees += $amount;
                            $lateFees = $amount;
                        }
                    }
                }
                $list['totalFees'] = $totalFees;
                return self::addFees($list, $studentModel);
            } else {
                if ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_NEPIA && $studentModel->is_army_ward == 0) {
                    foreach ($feeDetail as $value) {
                        if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE) {
                            $list[$value['fee_type']][] = $amount = ($value['amount']);
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = 1;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0) {
                            $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = $additionalSubjectCount;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type'] == FeeDetail::TOC_FEE_PER_SUBJECT && $previousTocSubjectsCount > 0) {
                            $list[$value['fee_type']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = $previousTocSubjectsCount;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                            $list[$value['fee_type']][] = $amount = $value['amount'];
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = 1;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type'] == FeeDetail::LATE_FEE && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                            if ($lateFees === 0) {
                                $list[$value['fee_type']][] = $amount = $value['amount'];
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                                $lateFees = $amount;
                            }
                        }
                    }
                } else {
                    foreach ($feeDetail as $value) {
                        if ($studentModel->disability_id != 33 || $studentModel->is_exserviceman != Student::IS_EX_SERVICEMAN_NO) {
                            if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE) {
                                $list[$value['fee_type']][] = $amount = ($value['amount']);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0) {
                                $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }
                        } else {
                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_MALE_FEE && $studentModel->gender == 'male' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount']);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_FEMALE_FEE && $studentModel->gender == 'female' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount']);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_FEMALE_FEE && $studentModel->gender == 'transgender' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount']);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE && !in_array($studentModel->social_class_id, [1, 4])) {
                                $list[$value['fee_type']][] = $amount = ($value['amount']);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_MALE_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0 && $studentModel->gender == 'male' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_FEMALE_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0 && $studentModel->gender == 'female' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_FEMALE_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0 && $studentModel->gender == 'transgender' && ($studentModel->social_class_id == 1 || $studentModel->social_class_id == 4)) {
                                $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type'] == FeeDetail::EXEMPTED_CATEGORY_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0 && !in_array($studentModel->social_class_id, [1, 4])) {
                                $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }
                        }

                        if ($value['fee_type'] == FeeDetail::TOC_FEE_PER_SUBJECT && $previousTocSubjectsCount > 0) {
                            $list[$value['fee_type']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = $previousTocSubjectsCount;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                            $list[$value['fee_type']][] = $amount = $value['amount'];
                            $list[$value['fee_type']][] = $value['amount'];
                            $list[$value['fee_type']][] = 1;
                            $totalFees += $amount;
                        }
                        if ($value['fee_type'] == FeeDetail::LATE_FEE && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                            if ($lateFees === 0) {
                                $list[$value['fee_type']][] = $amount = $value['amount'];
                                $list[$value['fee_type']][] = $value['amount'];
                                $list[$value['fee_type']][] = 1;
                                $totalFees += $amount;
                                $lateFees = $amount;
                            }
                        }
                    }
                }
                $list['totalFees'] = $totalFees;
                return self::addFees($list, $studentModel);
            }
        } elseif ($studentModel->stream_code == Stream::STREAM_2CODE || Student::isOndemandEligible($studentModel->id)) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type'] == FeeDetail::REGISTRATION_FEE_PER_SUBJECT && $studentModel->existing_learner != Student::IS_EXISTING_LEARNER_YES) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $mainSubjectsCount;
                    $totalFees += $amount;
                }

                if (in_array($studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE]) || $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                    if ($value['fee_type'] == FeeDetail::EXAM_FEE_PER_SUBJECT && $onDemandSubjectsCount > 0) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $onDemandSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $onDemandSubjectsCount;
                        $totalFees += $amount;
                    }
                } else {
                    if ($value['fee_type'] == FeeDetail::EXAM_FEE_PER_SUBJECT && $mainSubjectsCount > 0) {
                        $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }
                }

                if ($value['fee_type'] == FeeDetail::PRACTICAL_FEE_PER_SUBJECT && $practicalSubjectsCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $practicalSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $practicalSubjectsCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::TOC_FEE_PER_SUBJECT && $previousTocSubjectsCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $previousTocSubjectsCount;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::ADDITIONAL_FEE_PER_SUBJECT && $changeSubjectCount > 0 && $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_NO) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $changeSubjectCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $changeSubjectCount;
                    $totalFees += $amount;
                }
//                if ($value['fee_type'] == FeeDetail::CHANGE_EXAMC_ENTER && $countExamCenterChange > 0) {
//                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $countExamCenterChange);
//                    $list[$value['fee_type']][] = $value['amount'];
//                    $list[$value['fee_type']][] = $countExamCenterChange;
//                    $totalFees += $amount;
//                }

                if ($value['fee_type'] == FeeDetail::CHANGE_EXAMC_ENTER && $rcChangeCount > 1) {
                    $list[$value['fee_type']][] = $amount = ($value['amount']);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $countExamCenterChange;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $value['amount'];
                }
            }
            $list['totalFees'] = $totalFees;
            
            return self::addFees($list, $studentModel);
        }
    }

    public static function addFees($feesData = [], $studentModel)
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = self::find()->where(['student_id' => $studentModel->id,
            'module' => self::MODULE_REGISTRATION,
        ])->one();
        if (!empty($model) && $model->status == self::STATUS_PAID) {
            throw new \components\exceptions\AppException('You have already paid fees !!');
        }
        if (empty($model)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_REGISTRATION;
        }
        $model->total_fee = $feesData['totalFees'];

        $accountHeadArr = AccountHead::getRegistrationAccountHeadData($studentModel);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        $model->academic_year_code = $studentModel->academic_year_code;
        $model->admission_type = $studentModel->admission_type;

        $studentEservice = StudentEservice::findByStudentId($studentModel->id, [
            'eserviceId' => Eservice::CHANGE_STREAM,
            'orderBy' => ['id' => SORT_DESC],
        ]);
        if (!empty($studentEservice)) {
            $studentFeeModel = self::findById($studentEservice['student_fees_id'], [
                'payStatus' => self::STATUS_PAID,
            ]);
            if (!empty($studentFeeModel) && !empty($studentFeeModel['other_details'])) {
                $otherDetails = \yii\helpers\Json::decode($studentFeeModel['other_details']);
                $otherDetails = array_pop($otherDetails);
                if ($otherDetails['pay_status'] == self::STATUS_PAID) {
                    if ($otherDetails['total_fee'] < $feesData['totalFees']) {
                        $model->total_fee = $feesData['totalFees'] - $otherDetails['total_fee'];
                    } else {
                        $model->status = self::STATUS_PAID;
                    }
                }
            }
        }

        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    $feeDetailsModel->component_amount = $value[0];
                    $feeDetailsModel->unit_rate = $value[1];
                    $feeDetailsModel->no_of_unit = $value[2];
                    $feeDetailsModel->save();
                }
            }
            if ($model->status == self::STATUS_PAID) {
                \common\models\Student::processAfterRegistrationPayment([
                    'studentId' => $studentModel->id,
                    'studentFeeId' => $model->id,
                ]);
                \common\models\Student::generateReferenceNumber($studentModel->id);
            }
            return true;
        }
    }

    public static function getStudentFees($studentId)
    {
        $list = [];
        $data = self::findByStudentId($studentId, [
            'module' => self::MODULE_REGISTRATION,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['registrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }

    public static function getStudentFeesByStudentId($studentId)
    {
        $list = [];
        $data = self::findByStudentId($studentId, [
            'module' => self::MODULE_REGISTRATION,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['registrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }

    public static function checkShortFee($studentId)
    {
        $data = self::findByStudentId($studentId, [
            'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'existOnly' => true,
            'payStatus' => 0,
        ]);
        if ($data) {
            return true;
        }
        return false;
    }

    public static function calculateReAppearStudentFees($subjectCode, $params = [])
    {
        if (!Student::isOndemandEligible(Yii::$app->student->identity->id)) {
            throw new \components\exceptions\AppException('You are not eligible for on-demand examination');
        }
        $streamCode = Yii::$app->student->identity->stream_code;
        $courseCode = Yii::$app->student->identity->course_code;
        if (Yii::$app->student->identity->stream_code < Stream::STREAM_3CODE) {
            if ($courseCode == Course::SECONDARY) {
                $streamCode = Stream::STREAM_3CODE;
            }
            if ($courseCode == Course::SENIOR_SECONDARY) {
                $streamCode = Stream::STREAM_4CODE;
            }
        }
        $fees = \common\models\Fee::findByKeys([
//                    'academicYearCode' => Yii::$app->student->identity->academic_year_code,
            'streamCode' => $streamCode,
            'courseCode' => $courseCode,
        ]);

        $moduleType = (isset($params['moduleType'])) ? $params['moduleType'] : '';
        $postExamCenter = (isset($params['examCenter'])) ? $params['examCenter'] : '';

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
            'resultCount' => 'all',
        ]);

        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $params['resultFormat'] = caching\ModelCache::RETURN_TYPE_OBJECT;
        $params['resultCount'] = caching\ModelCache::RETURN_ONE;
        $subject = Subject::findByCode($subjectCode, $params);

        if (empty($subject)) {
            throw new \components\exceptions\AppException('Subject Not found !!');
        }

        $onDemandSubjects = \common\models\ExamOnDemand::findByStudentId(Yii::$app->student->identity->id, [
            'resultCount' => 'all',
        ]);

//        print"<pre>";var_dump($totalSubjectCount);die;
        $list = [];
        $totalFees = 0;
        $lateFees = 0;
        $onDemandSubjectsCount = count($onDemandSubjects);
        $countExamCenterChange = 0;

        if (!empty($onDemandSubjects)) {
            $examcenters = \yii\helpers\ArrayHelper::getColumn($onDemandSubjects, 'exam_center_code');
            $uniqueExamCenters = array_unique($examcenters);
            $countExamCenterChange = \yii\helpers\ArrayHelper::isIn($postExamCenter, $uniqueExamCenters) ? 0 : 1;
        }
//        $countExamCenterChange = 0;
        foreach ($feeDetail as $value) {
            if ($value['fee_type'] == FeeDetail::EXAM_FEE_PER_SUBJECT) {
                $list[$value['fee_type']][] = $amount = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $amount;
            }

//  commented condition for ODE consent only.
            if ($value['fee_type'] == FeeDetail::PRACTICAL_FEE_PER_SUBJECT && $subject->is_practical == Subject::IS_PRACTICAL_YES) {
                $list[$value['fee_type']][] = $amount = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $amount;
            }
//  commented condition for ODE consent only.

            if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $value['amount'];
            }
//            if ($value['fee_type'] == FeeDetail::CHANGE_EXAMC_ENTER && $countExamCenterChange > 0) {
//                $list[$value['fee_type']][] = $amount = ($value['amount'] * $countExamCenterChange);
//                $list[$value['fee_type']][] = $value['amount'];
//                $list[$value['fee_type']][] = $countExamCenterChange;
//                $totalFees += $amount;
//            }
        }
        $list['totalFees'] = $totalFees;

        // Only for NTA ODE Book
//        if(Yii::$app->student->identity->is_nta){
//            $publicexamFee = 0;
//            $ifApplied = \common\models\ExamOnDemand::findByStudentId(Yii::$app->student->identity->id, [
//                        'subjectCode' => $subjectCode,
//                        'confirmFromDate' => '2020-07-01'
//            ]);
//            if(empty($ifApplied)){
//                $publicexamFee = FeeDetail::PUBLIC_EXAM_FEE;
//                if($subject->is_practical == Subject::IS_PRACTICAL_YES){
//                    $publicexamFee += FeeDetail::PUBLIC_EXAM_PRACTICAL_FEE;
//                }
//
//                $list['totalFees'] = $totalFees - $publicexamFee;
//            }
//        }
        // Only for NTA ODE Book

        if (empty($list)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }

        // Check for entry in the table
//        $freeSubject = StudentFreeExamSubject::findByStudentId(Yii::$app->student->identity->id, ['subjectCode' => $subjectCode]);
//        $isFree = 0;
//        if(!empty($freeSubject)){
//            $isFree = 1;
//        }
        $model = new StudentFee();
        $model->student_id = Yii::$app->student->identity->id;
        $model->stream_code = Yii::$app->student->identity->stream_code;
        $model->module = (!empty($moduleType)) ? $moduleType : self::MODULE_RE_APPEAR;
        //$model->total_fee = $isFree == 1 ? 0: $list['totalFees'];
        $model->total_fee = $list['totalFees'];
        $accountHeadArr = AccountHead::getOnDemandBookAccountHeadData(Yii::$app->student->identity, [
            'streamCode' => $streamCode,
        ]);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $academicYearCode = AcademicYear::getActiveAcademicYearCode($streamCode);

        // Only for NTA ODE Book
//        if(Yii::$app->student->identity->is_nta){
//            $academicYearCode = AcademicYear::ACADEMIC_YEAR_2020;
//        }
        // Only for NTA ODE Book

        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        $model->academic_year_code = $academicYearCode;

        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($list as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    //$feeDetailsModel->component_amount = $isFree == 1 ? 0: $value[0];
                    //$feeDetailsModel->unit_rate = $isFree == 1 ? 0: $value[1];
                    $feeDetailsModel->component_amount = $value[0];
                    $feeDetailsModel->unit_rate = $value[1];
                    $feeDetailsModel->no_of_unit = $value[2];
                    $feeDetailsModel->save();
                }
            }
            return $model;
        }
    }

    public static function otherFeeComponentName($module)
    {
        $modulesList = [
            self::MODULE_SHORT_FEE => 'Short Fee',
            self::MODULE_E_SERVICES => 'E Service',
            self::MODULE_RE_APPEAR => 'Re Appear',
            self::MODULE_RESULT_CORRECTION => 'Result Correction',
        ];
        return (isset($modulesList[$module])) ? $modulesList[$module] : '';
    }

    public static function addEserviceFees($feesData = [])
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = new StudentFee();
        $model->student_id = Yii::$app->student->identity->id;
        $model->stream_code = Yii::$app->student->identity->stream_code;
        $model->module = self::MODULE_E_SERVICES;
        $model->total_fee = $feesData['totalFees'];
        $model->other_details = $feesData['otherDetails'];

        if (isset($feesData['eserviceId']) && !empty($feesData['eserviceId'])) {
            if ($feesData['eserviceId'] == Eservice::DIVYANG) {
                $model->status = StudentFee::STATUS_PAID;               
            }
        }
        
        $accountHeadArr = AccountHead::getEserviceAccountHeadData(Yii::$app->student->identity, [
            'eserviceId' => $feesData['eserviceId'],
        ]);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        if (in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        } else {
            $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE);
        }

        $model->academic_year_code = $academicYearCode;
        $model->admission_type = Yii::$app->student->identity->admission_type;

        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getEServiceFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = $key;
                    $feeDetailsModel->component_amount = $value['totalFee'];
                    $feeDetailsModel->unit_rate = $value['unitRate'];
                    $feeDetailsModel->no_of_unit = $value['noOfUnits'];
                    $feeDetailsModel->save(false);
                }
            }
            return $model->id;
        }
    }

    public static function addResultCorrectionFees($feesData = [])
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = new StudentFee();
        $model->student_id = Yii::$app->student->identity->id;
        $model->stream_code = Yii::$app->student->identity->stream_code;
        $model->module = self::MODULE_RESULT_CORRECTION;
        $model->total_fee = $feesData['totalFees'];
        $model->other_details = $feesData['otherDetails'];

        
        $accountHeadArr = AccountHead::getResultCorrectionAccountHeadData(Yii::$app->student->identity, [
            'resultCorrectionId' => $feesData['resultCorrectionId'],
        ]);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        if (in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        } else {
            $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE);
        }

        $model->academic_year_code = $academicYearCode;
        $model->admission_type = Yii::$app->student->identity->admission_type;

        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getEServiceFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = $key;
                    $feeDetailsModel->component_amount = $value['totalFee'];
                    $feeDetailsModel->unit_rate = $value['unitRate'];
                    $feeDetailsModel->no_of_unit = $value['noOfUnits'];
                    $feeDetailsModel->save(false);
                }
            }
            return $model->id;
        }
    }
    
    public static function processAfterPayment($studentFeeId)
    {
        $studentFeesModel = StudentFee::findById($studentFeeId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;
            $studentFeesModel->save(true, ['status']);
        }

        return true;
    }

    public static function _calculateExamFeeLateDays()
    {
        $days = 0;
        $activeExamBlock = \common\models\BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);

        if (empty($activeExamBlock)) {
            throw new \components\exceptions\AppException('Oops!! No active exam block found');
        }
//        $activeExamBlock['examEndDate'] = '2023-09-11';
        $currentDateTimestamp = time();
        $endDateTimestamp = strtotime($activeExamBlock['examEndDate']);
        $endDate = date('Y-m-d H:i:s', $endDateTimestamp);
        $currentDate = date('Y-m-d H:i:s', $currentDateTimestamp);
        $earlier = new \DateTime($endDate);
        $later = new \DateTime($currentDate);

        if ($later < $earlier) {
            return $days;
        }

        $days = (int) $later->diff($earlier)->format("%a");
        return $days;
    }

    public static function calculateExamFee($studentId, $params = [])
    {
        $excludeLateFee = $params['excludeLateFee'] ?? false;
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $fees = \common\models\Fee::findByKeys([
            'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            'streamCode' => $studentModel->stream_code,
            'courseCode' => $studentModel->course_code,
            'admissionType' => $studentModel->admission_type,
        ]);
        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
            'resultCount' => 'all',
        ]);

        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $examSubjects = [];
        $totalPracticalExamSubjects = 0;

        if (!empty($params['selectedSubjects'])) {
            $examSubjects = $params['selectedSubjects'];
        }
        if (empty($examSubjects)) {
            throw new \components\exceptions\AppException('No exam subjects selected found');
        }
        foreach ($examSubjects as $examSubject) {
            $subjectModel = Subject::findByCode($examSubject);
            if ($subjectModel['is_practical'] == Subject::IS_PRACTICAL_YES) {
                $totalPracticalExamSubjects += 1;
            }
        }
        $totalExamSubjects = count($examSubjects);
        $totalFees = 0;
        $lateDays = 0;
        $list = [];
        $lateFees = 0;

        if (!$excludeLateFee && $studentModel->is_exam_fee == Student::EXAM_FEE_ELIGIBLE) {
            $lateDays = self::_calculateExamFeeLateDays();
        }
        // Late fee exemption of studentnts of jammu and kashmir;
//        $studentAddress = StudentAddress::getStudentAddress($studentId);
//        if(!empty($studentAddress) && !empty($studentAddress['correspondenceAddress']) && !empty($studentModel->study_center_id)){
//            $addressPincode = !empty($studentAddress['correspondenceAddress']['pincode']) ? substr($studentAddress['correspondenceAddress']['pincode'], 0, 2) : '';
//            $studyCenterModel = StudyCenter::findById($studentModel->study_center_id);
//            $aiPincode = !empty($studyCenterModel) && !empty($studyCenterModel['pincode']) ? substr($studyCenterModel['pincode'], 0, 2) : '';
//            if(!empty($addressPincode) && in_array($addressPincode, ['18', '19']) && !empty($aiPincode) && in_array($aiPincode, ['18', '19'])){
//                $lateDays = 0;
//            }
//        }

        foreach ($feeDetail as $value) {
            if ($value['fee_type'] == FeeDetail::PUBLIC_EXAM_FEE_PER_SUBJECT) {
                $list[$value['fee_type']][] = $amount = ($value['amount'] * $totalExamSubjects);
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $totalExamSubjects;
                $totalFees += $amount;
            }

            if ($value['fee_type'] == FeeDetail::PUBLIC_EXAM_PRACTICAL_FEE_PER_SUBJECT && $totalPracticalExamSubjects > 0) {
                $list[$value['fee_type']][] = $amount = ($value['amount'] * $totalPracticalExamSubjects);
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $totalPracticalExamSubjects;
                $totalFees += $amount;
            }

            if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list[$value['fee_type']][] = $amount = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $amount;
            }
            if ($lateDays > 0) {
                if ($lateDays <= FeeDetail::PUBLIC_EXAM_LATE_FEE_DAYS) {
                    if ($lateFees === 0) {
                        $lateFeeAmount = FeeDetail::PUBLIC_EXAM_LATE_FEE_PER_SUBJECT;
                        if ($studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN) {
                            $lateFeeAmount = FeeDetail::PUBLIC_EXAM_LATE_FEE_PER_SUBJECT_FOREIGN;
                        }
                        $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $amount = ($lateFeeAmount * $totalExamSubjects);
                        $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $lateFeeAmount;
                        $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $totalExamSubjects;
                        $totalFees += $amount;
                        $lateFees = $amount;
                    }
                } else {
                    if ($lateFees === 0) {
                        if ($studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC) {
                            $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $amount = FeeDetail::PUBLIC_EXAM_LATE_FEE_CONSOLIDATED;
                        } else {
                            $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $amount = FeeDetail::PUBLIC_EXAM_LATE_FEE_CONSOLIDATED_FOREIGN;
                        }
                        $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? FeeDetail::PUBLIC_EXAM_LATE_FEE_CONSOLIDATED : FeeDetail::PUBLIC_EXAM_LATE_FEE_CONSOLIDATED_FOREIGN;
                        $list[FeeDetail::PUBLIC_EXAM_LATE_FEE][] = 1;
                        $totalFees += $amount;
                        $lateFees = $amount;
                      
                    }
                }
                 
            }
        }
        $list['totalFees'] = $totalFees;
        return self::addExamFees($list, $studentModel, $params);
    }

    public static function addExamFees($feesData = [], $studentModel, $params)
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = new StudentFee();
        $model->student_id = $studentModel->id;
        $model->stream_code = $studentModel->stream_code;
        $model->module = self::MODULE_EXAM_FEE;
        $model->total_fee = $feesData['totalFees'];
        $model->other_details = \yii\helpers\Json::encode([
            'studentId' => $studentModel->id,
            'selectedSubjects' => $params['selectedSubjects'],
            'activeExamBlock' => [
                $params['activeExamBlock']['academicYearCode'],
                $params['activeExamBlock']['blockCode'],
            ],
            'isFaExam' => (isset($params['isFaExam']) ? $params['isFaExam'] : '')
        ]);

        $accountHeadArr = AccountHead::getPublicExamAccountHeadData($studentModel);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        $model->academic_year_code = $academicYearCode;
        if ($model->save()) {
            foreach ($feesData as $key => $value) {
                if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    $feeDetailsModel->component_amount = $value[0];
                    $feeDetailsModel->unit_rate = $value[1];
                    $feeDetailsModel->no_of_unit = $value[2];
                    $feeDetailsModel->save();
                }
            }
            return $model->id;
        }
    }

    public static function getStudentAllEligibleSubjects($studentId, $params = []) {
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        $studentModel = Student::findById($studentId, [
            'applicationStatus' => Student::APPLICATION_STATUS_APPROVED,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (!$studentModel) {
            return false;
        }
        // new condition check for public exam eligibility
        if (Student::checkPublicExamEligibilty($studentModel, true)) {
            return false;
        }
        if ($studentModel->stream_code !== Stream::STREAM_1CODE || !in_array($studentModel->course_code, [Course::SECONDARY, Course::SENIOR_SECONDARY]) ) {
            return false;
        }
        $examSubjects = StudentExamSubject::findByStudentId($studentId, [
            'academicYearCode' => $activeExamBlock['academicYearCode'],
            'blockCode' => $activeExamBlock['blockCode'],
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        $existingLearnerSubjects = [];
        if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
            $existingLearnerSubjects = ExistingStudent::getValidSubjects($studentModel->enrollment_no);
        }
        $studentSubjects = StudentSubject::getStudentSubject($studentId, [
            'notResultBlocked' => true,
            'notToc' => true,
        ]);

        $studentSubjectsResult = StudentSubject::getSubjectResult($studentId, [
            'notResultBlocked' => true,
            'notToc' => true,
            'resultStatus' => StudentSubject::IS_RESULT_PASS,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        $examSubjects = \yii\helpers\ArrayHelper::getColumn($examSubjects, 'subject_code');
        $examFeeStatusPaid = StudentFee::checkStudentFeeStatus([
            'studentId' => $studentId,
            'module' => StudentFee::MODULE_EXAM_FEE,
        ]);
        $paidSubjects = [];
        if ($examFeeStatusPaid) {
            foreach ($examSubjects as $key => $examSubject) {
                $paidSubjects[$examSubject] = $studentSubjects[$examSubject];
                unset($studentSubjects[$examSubject]);
            }
        }

        $selectedSubjects = [];
        foreach ($studentSubjects as $key => $studentSubject) {
            if(!empty($existingLearnerSubjects)) {
                if((empty($existingLearnerSubjects[$key]) || $existingLearnerSubjects[$key] != 'S') && $existingLearnerSubjects[$key] != 'BA') {
                    // $selectedSubjects[] = $key;
                    $selectedSubjects[$key] = $studentSubject;
                }
            } else {
                // $selectedSubjects[] = $key;
                $selectedSubjects[$key] = $studentSubject;
            }
        }

        if (empty($selectedSubjects)) {
            return false;
            // throw new \components\exceptions\AppException('Please select atleast one subject.');
        }
        $totalSelectedSubject = count($selectedSubjects);
        if (!empty($examSubjects)) {
            $totalSelectedSubject += count($examSubjects);
        }

        if ($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY) {
            $year = $activeExamBlock['academicYearCode'] - $studentModel->x_passing_year;
            if ($year < Student::YEAR_GAP && $totalSelectedSubject > StudentSubject::MAX_EXAM_SUBJECT_2018) {
                for($i=StudentSubject::MAX_EXAM_SUBJECT_2018; $i<$totalSelectedSubject; $i++) {
                    unset($selectedSubjects[$i]);
                }
                // throw new \components\exceptions\AppException('You can select ' . StudentSubject::MAX_EXAM_SUBJECT_2018 . ' subjects only.');
            }
        }
        $selectedCourseGroups = [];
        $examSubjectGroups = StudentExamSubject::getExamSubjectGroups();
        foreach ($selectedSubjects as $selectedSubjectCode => $selectedSubject) {
            foreach ($examSubjectGroups as $key => $examSubjectGroup) {
                if (in_array($selectedSubjectCode, $examSubjectGroup)) {
                    $selectedCourseGroups[$selectedSubjectCode] = $key;
                }
            }
        }
        if (!empty($selectedCourseGroups)) {
            $duplicate_subjects = [];
            foreach ($selectedCourseGroups as $key => $value) {
                $duplicate_subjects[$value][] = $key;
            }
            if (!empty($duplicate_subjects)) {
                $message = '';
                foreach ($duplicate_subjects as $key => $value) {
                    if (count($value) >= 2) {
                        foreach ($value as $val) {
                            $message .= \common\models\Subject::getName($val) . ', ';
                        }
                        // return false;
                        // throw new \components\exceptions\AppException($message . '  has exams on same day. You can select only one of them.');
                    }
                }
            }
        }

        return $selectedSubjects;
    }

    public static function getStudentExamFeeForAllEligibleSubjects($studentId, $params = []) {
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        $selectedSubjects = self::getStudentAllEligibleSubjects($studentId, $params);
        if (empty($selectedSubjects)) {
            return false;
        }

        $studentFeeId = self::calculateExamFee($studentId, [
            'selectedSubjects' => array_keys($selectedSubjects),
            'activeExamBlock' => $activeExamBlock,
            'excludeLateFee' => true
        ]);

        return $studentFeeId;        
    }

    public static function getStudentExamFeeForSelectedEligibleSubjects($studentId, $params = []) {
        if (!isset($params['selectedSubjects'])) {
            return false;
        }
        $activeExamBlock = BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
        $allEligibleSubjects = self::getStudentAllEligibleSubjects($studentId, $params);
        if (empty($allEligibleSubjects)) {
            return false;
        }
        $selectedSubjects = [];
        foreach($params['selectedSubjects'] as $selectedSubject) {
            foreach($allEligibleSubjects as $eligibleSubjectCode => $eligibleSubject) {
                if ($selectedSubject == $eligibleSubjectCode) {
                    $selectedSubjects[] = $selectedSubject;
                    break;
                }
            }            
        }
        if (empty($selectedSubjects)) {
            return false;
        }

        $studentFeeId = self::calculateExamFee($studentId, [
            'selectedSubjects' => $selectedSubjects,
            'activeExamBlock' => $activeExamBlock,
            'excludeLateFee' => true
        ]);

        return $studentFeeId;        
    }

    public static function calculateVirutalRegistrationFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $fees = \common\models\Fee::findByKeys([
            // 'academicYearCode' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            'academicYearCode' => $studentModel->academic_year_code,
            'streamCode' => $studentModel->stream_code,
            'courseCode' => $studentModel->course_code,
            'admissionType' => $studentModel->admission_type,
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        // echo '<pre>'; print_r($fees);die;

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
            'resultCount' => 'all',
        ]);

        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $totalFees = 0;
        $list = [];

        // echo '<pre>'; print_r($feeDetail);die;
        
        foreach ($feeDetail as $value) {
            if ($studentModel->social_class_id == ListType::GENERAL_CATEGORY && $studentModel->gender == Student::GENDER_MALE && $value['fee_type'] == FeeDetail::TYPE_VIRTUAL_GEN_MALE && (!$studentModel->disability_id || $studentModel->disability_id == ListType::DISABILITY_NOT_APPLICABLE)) {
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $value['amount'];
            } elseif (!($studentModel->social_class_id == ListType::GENERAL_CATEGORY && $studentModel->gender == Student::GENDER_MALE && (!$studentModel->disability_id || $studentModel->disability_id == ListType::DISABILITY_NOT_APPLICABLE)) && $value['fee_type'] == FeeDetail::TYPE_VIRTUAL_ALL) {
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $value['amount'];
            } elseif ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = $value['amount'];
                $list[$value['fee_type']][] = 1;
                $totalFees += $value['amount'];
            }
        }
        //    print_r($list);exit;
        $list['totalFees'] = $totalFees;
        return self::addVirtualRegistrationFees($list, $studentModel, $params);
    }

    public static function addVirtualRegistrationFees($feesData = [], $studentModel, $params)
    {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = self::find()->where(['student_id' => $studentModel->id,
            'module' => self::MODULE_VIRTUAL_REGISTRATION,
        ])->one();
        if (!empty($model) && $model->status == self::STATUS_PAID) {
            throw new \components\exceptions\AppException('You have already paid fees !!');
        }
        if (empty($model)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_VIRTUAL_REGISTRATION;
        }

        $model->total_fee = $feesData['totalFees'];
        $model->other_details = \yii\helpers\Json::encode([
            // 'studentId' => $studentModel->id,
            // 'selectedSubjects' => $params['selectedSubjects'],
            // 'activeExamBlock' => [
            //     $params['activeExamBlock']['academicYearCode'],
            //     $params['activeExamBlock']['blockCode']
            // ]
        ]);

        $accountHeadArr = AccountHead::getVirtualAccountHeadData($studentModel);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }
        $model->account_head = $accountHeadArr['accountHead'];
        $model->account_sub_head = $accountHeadArr['accountSubHead'];
        // $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        // $model->academic_year_code = $academicYearCode;
        $model->academic_year_code = $studentModel->academic_year_code;
        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($feesData as $key => $value) {                
                if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                    $feeDetailsModel = new StudentFeeDetail();
                    $feeDetailsModel->student_fees_id = $model->id;
                    $feeDetailsModel->component_type = (string) $key;
                    $feeDetailsModel->component_amount = $value[0];
                    $feeDetailsModel->unit_rate = $value[1];
                    $feeDetailsModel->no_of_unit = $value[2];
                    $feeDetailsModel->save();
                }
            }
            return $model->id;
        }
    }

    public static function getVirtualRegistrationFee($studentId)
    {
        $list = [];
        $data = self::findByStudentId($studentId, [
            'module' => self::MODULE_VIRTUAL_REGISTRATION,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['virtualRegistrationFees'] = $total;
        $list['id'] = $data['id'];
        return $list;
    }

    public static function getStudentExamFee($feeId)
    {
        $list = [];
        $data = self::findById($feeId, [
            'module' => self::MODULE_EXAM_FEE,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['examFees'] = $total;
        $list['total_fee'] = $data['total_fee'];
        $list['id'] = $data['id'];
        $list['account_sub_head'] = $data['account_sub_head'];
        return $list;
    }

    public static function getStudentExamFeeByStudentId($studentId, $params = [])
    {
        $list = [];
        $queryParams = [
            'module' => self::MODULE_EXAM_FEE,
            'payStatus' => self::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
        ];
        $queryParams = \yii\helpers\ArrayHelper::merge($queryParams, $params);
        $studentFeeModels = self::findByStudentId($studentId, $queryParams);
        if (empty($studentFeeModels)) {
            return $list;
        }

        $list['fees'] = 0;
        $list['applicationFees'] = 0;
        $list['totalFees'] = 0;
        foreach ($studentFeeModels as $studentFeeModel) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($studentFeeModel['id'], [
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            $list['totalFees'] += $studentFeeModel['total_fee'];

            foreach ($feeDetails as $key => $value) {
                if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list['applicationFees'] += $value['component_amount'];
                } else {
                    $list['fees'] += $value['component_amount'];
                }
            }
            $list['id'] = $studentFeeModel['id'];
            $list['feeIds'][] = $studentFeeModel['id'];
        }
        return $list;
    }

    public static function getPaymentModules()
    {
        return [
            self::MODULE_REGISTRATION => 'Registrations',
            self::MODULE_SHORT_FEE => 'Short Fees',
            self::MODULE_E_SERVICES => 'E Services',
            self::MODULE_RE_APPEAR => 'Re Appear',
            self::MODULE_ONDEMAND_BOOK => 'On Demand Book',
            self::MODULE_RESULT_CORRECTION => 'Result Correction'
        ];
    }

    public static function calculateOnDemandRecheckFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $streamCode = \common\models\Stream::STREAM_1CODE;
        if ($studentModel->course_code == \common\models\Course::SECONDARY) {
            $streamCode = \common\models\Stream::STREAM_3CODE;
        } else {
            $streamCode = \common\models\Stream::STREAM_4CODE;
        }

        $recheckSubjects = [];
        $revaluationSubjects = [];

        if (empty($params['submittedSubjects'])) {
            throw new \components\exceptions\AppException('Please select subjects for Rechecking or revaluation');
        }

        foreach ($params['submittedSubjects'] as $subjectCode => $type) {
            if ($type == StudentSubjectRecheck::TYPE_RECHECK) {
                $recheckSubjects[] = $subjectCode;
            } elseif ($type == StudentSubjectRecheck::TYPE_REVALUATE) {
                $revaluationSubjects[] = $subjectCode;
            }
        }

        $totalRecheckSubject = !empty($recheckSubjects) ? count($recheckSubjects) : 0;
        $totalRevaluationSubject = !empty($revaluationSubjects) ? count($revaluationSubjects) : 0;
        $studentFeeDetail = [];
        $total_fee = 0;
        if ($totalRecheckSubject > 0) {
            $totalRecheckSubjectfee = $totalRecheckSubject * FeeDetail::ONDEMAND_RECHECK_FEE_PER_SUBJECT;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['unit'] = $totalRecheckSubject;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['unit_fee'] = FeeDetail::ONDEMAND_RECHECK_FEE_PER_SUBJECT;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['total_unit_fee'] = $totalRecheckSubjectfee;
            $total_fee += $totalRecheckSubjectfee;
        }

        if ($totalRevaluationSubject > 0) {
            $totalRevaluationSubjectfee = $totalRevaluationSubject * FeeDetail::ONDEMAND_EXAM_REVAL_FEE_PER_SUBJECT;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['unit'] = $totalRevaluationSubject;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['unit_fee'] = FeeDetail::ONDEMAND_EXAM_REVAL_FEE_PER_SUBJECT;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['total_unit_fee'] = $totalRevaluationSubjectfee;
            $total_fee += $totalRevaluationSubjectfee;
        }
        if (!empty($total_fee)) {
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit'] = 1;
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit_fee'] = 50;
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['total_unit_fee'] = 50;
            $total_fee += $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit_fee'];
        }
        $accountHead = (int) substr($params['accountSubHead'], 0, 2);
        $accountSubHead = (int) $params['accountSubHead'];
        if (empty($accountSubHead) || empty($accountHead)) {
            throw new \components\exceptions\AppException('Account head/Sub head can not be empty !!');
        }
        $model = self::find()->where(['student_id' => $studentModel->id,
            'module' => self::MODULE_RECHECK_FEE,
            'account_head' => $accountHead,
            'account_sub_head' => $accountSubHead,
            'status' => self::STATUS_UNPAID,
        ])->one();

        if (empty($model)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_RECHECK_FEE;
        }
        $model->total_fee = $total_fee;
        $model->academic_year_code = AcademicYear::getActiveAcademicYearCode($streamCode);
        $model->account_head = $accountHead;
        $model->account_sub_head = $accountSubHead;
        $model->other_details = \yii\helpers\Json::encode(['submittedSubjects' => $params['submittedSubjects'], 'examYear' => $params['examYear']]);
        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }
            foreach ($studentFeeDetail as $key => $value) {
                $feeDetailsModel = new StudentFeeDetail();
                $feeDetailsModel->student_fees_id = $model->id;
                $feeDetailsModel->component_type = (string) $key;
                $feeDetailsModel->component_amount = $value['total_unit_fee'];
                $feeDetailsModel->unit_rate = $value['unit_fee'];
                $feeDetailsModel->no_of_unit = $value['unit'];
                $feeDetailsModel->save();
            }
            return $model->id;
        }
        return false;
    }

    public static function calculatePublicExamRecheckFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);
        $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        if (empty($blockCode) || empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops!! no active public exam block or academic year found");
        }

        $recheckSubjects = [];
        $revaluationSubjects = [];

        if (empty($params['submittedSubjects'])) {
            throw new \components\exceptions\AppException('Please select subjects for Rechecking or revaluation');
        }

        foreach ($params['submittedSubjects'] as $subjectCode => $type) {
            if ($type == StudentSubjectRecheck::TYPE_RECHECK) {
                $recheckSubjects[] = $subjectCode;
            } elseif ($type == StudentSubjectRecheck::TYPE_REVALUATE) {
                $revaluationSubjects[] = $subjectCode;
            }
        }

        $totalRecheckSubject = !empty($recheckSubjects) ? count($recheckSubjects) : 0;
        $totalRevaluationSubject = !empty($revaluationSubjects) ? count($revaluationSubjects) : 0;
        $studentFeeDetail = [];
        $total_fee = 0;
        $recheckFee = FeeDetail::PUBLIC_EXAM_RECHECK_FEE_PER_SUBJECT;
        $revalFee = FeeDetail::PUBLIC_EXAM_REVAL_FEE_PER_SUBJECT;
        $onlineFee = FeeDetail::ONLINE_PROCESSING_FEE;
        $admissionType = $studentModel->admission_type;
        if ($admissionType == Student::ADMISSION_TYPE_FOREIGN) {
            $recheckFee = FeeDetail::PUBLIC_EXAM_RECHECK_FEE_FOREIGN;
            $revalFee = FeeDetail::PUBLIC_EXAM_REVAL_FEE_FOREIGN;
            $onlineFee = FeeDetail::ONLINE_PROCESSING_FEE_FOREIGN;
        }

        if ($totalRecheckSubject > 0) {
            $totalRecheckSubjectfee = $totalRecheckSubject * $recheckFee;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['unit'] = $totalRecheckSubject;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['unit_fee'] = $recheckFee;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_RECHECK]['total_unit_fee'] = $totalRecheckSubjectfee;
            $total_fee += $totalRecheckSubjectfee;
        }

        if ($totalRevaluationSubject > 0) {
            $totalRevaluationSubjectfee = $totalRevaluationSubject * $revalFee;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['unit'] = $totalRevaluationSubject;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['unit_fee'] = $revalFee;
            $studentFeeDetail[StudentSubjectRecheck::TYPE_REVALUATE]['total_unit_fee'] = $totalRevaluationSubjectfee;
            $total_fee += $totalRevaluationSubjectfee;
        }
        if (!empty($total_fee)) {
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit'] = 1;
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit_fee'] = $onlineFee;
            $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['total_unit_fee'] = $onlineFee;
            $total_fee += $studentFeeDetail[FeeDetail::APPLICATION_FORM_FEE]['unit_fee'];
        }

        $accountHead = (int) substr($params['accountSubHead'], 0, 2);
        $accountSubHead = (int) $params['accountSubHead'];
        if (empty($accountSubHead) || empty($accountHead)) {
            throw new \components\exceptions\AppException('Account head/Sub head can not be empty !!');
        }
        $model = self::find()->where(['student_id' => $studentModel->id,
            'module' => self::MODULE_RECHECK_FEE,
            'account_head' => $accountHead,
            'account_sub_head' => $accountSubHead,
            'status' => self::STATUS_UNPAID,
        ])->one();

        if (empty($model)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_RECHECK_FEE;
        }
        $model->total_fee = $total_fee;
        $model->academic_year_code = $academicYearCode;
        $model->account_head = $accountHead;
        $model->account_sub_head = $accountSubHead;
        $model->other_details = \yii\helpers\Json::encode(['submittedSubjects' => $params['submittedSubjects'], 'examYear' => $params['examYear'], 'publicExam' => true]);
        $model->admission_type = $admissionType;
        if ($model->save()) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($feeDetails)) {
                foreach ($feeDetails as $key => $value) {
                    $value->delete();
                }
            }

            foreach ($studentFeeDetail as $key => $value) {
                $feeDetailsModel = new StudentFeeDetail();
                $feeDetailsModel->student_fees_id = $model->id;
                $feeDetailsModel->component_type = (string) $key;
                $feeDetailsModel->component_amount = $value['total_unit_fee'];
                $feeDetailsModel->unit_rate = $value['unit_fee'];
                $feeDetailsModel->no_of_unit = $value['unit'];
                $feeDetailsModel->save();
            }
            return $model->id;
        }
    }

    public static function getStudentRecheckFee($studentId)
    {
        $list = [];
        $data = self::findByStudentId($studentId, [
            'module' => self::MODULE_RECHECK_FEE,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['examFees'] = $total;
        $list['id'] = $data['id'];
        $list['account_sub_head'] = $data['account_sub_head'];
        $list['total_fee'] = $data['total_fee'];
        return $list;
    }

    public static function getStudentPublicExamRecheckFee($id)
    {
        $list = [];
        $data = self::findById($id, [
            'module' => self::MODULE_RECHECK_FEE,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['total_fee'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['examFees'] = $total;
        $list['id'] = $data['id'];
        $list['account_sub_head'] = $data['account_sub_head'];
        return $list;
    }

    public static function calculateTmaFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $tmaSubjects = [];

        if (!empty($params['selectedSubjects'])) {
            $tmaSubjects = $params['selectedSubjects'];
        }
        if (empty($tmaSubjects)) {
            throw new \components\exceptions\AppException('No selected TMA subjects found');
        }

        $totalTmaSubjects = count($tmaSubjects);
        $totalFees = 0;
        $list = [];

        $list[FeeDetail::TMA_FEE_PER_SUBJECT][] = $amount = (FeeDetail::TMA_FEE_AMOUNT_PER_SUBJECT * $totalTmaSubjects);
        $list[FeeDetail::TMA_FEE_PER_SUBJECT][] = FeeDetail::TMA_FEE_AMOUNT_PER_SUBJECT;
        $list[FeeDetail::TMA_FEE_PER_SUBJECT][] = $totalTmaSubjects;
        $totalFees += $amount;

        $list[FeeDetail::APPLICATION_FORM_FEE][] = $amount = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = 1;
        $totalFees += $amount;

        $list['totalFees'] = $totalFees;

        if (!empty($list)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_TMA_FEE;
            $model->total_fee = $list['totalFees'];
            $model->other_details = \yii\helpers\Json::encode([
                'studentId' => $studentModel->id,
                'selectedSubjects' => $params['selectedSubjects'],
            ]);
            $accountHeadArr = AccountHead::getEserviceAccountHeadData($studentModel, [
                'eserviceId' => Eservice::TMA_Fee,
            ]);
            if (empty($accountHeadArr)) {
                throw new \components\exceptions\AppException('Oops !! account head data is missing');
            }
            $model->account_head = $accountHeadArr['accountHead'];
            $model->account_sub_head = $accountHeadArr['accountSubHead'];
            $model->academic_year_code = AcademicYear::getActiveAcademicYearCode($studentModel->stream_code);
            if ($model->save()) {
                foreach ($list as $key => $value) {
                    if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                        $feeDetailsModel = new StudentFeeDetail();
                        $feeDetailsModel->student_fees_id = $model->id;
                        $feeDetailsModel->component_type = (string) $key;
                        $feeDetailsModel->component_amount = $value[0];
                        $feeDetailsModel->unit_rate = $value[1];
                        $feeDetailsModel->no_of_unit = $value[2];
                        $feeDetailsModel->save();
                    }
                }
                return $model->id;
            }
        }
    }

    public static function getStudentTmaFee($feeId)
    {
        $list = [];
        $data = self::findById($feeId, [
            'module' => self::MODULE_TMA_FEE,
        ]);
        if (empty($data)) {
            return $list;
        }
        $feeDetails = StudentFeeDetail::findByStudentFeesId($data['id'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);
        $list['totalFees'] = $data['total_fee'];
        $total = 0;
        foreach ($feeDetails as $key => $value) {
            if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                $list['applicationFees'] = $value['component_amount'];
            } else {
                $total += $value['component_amount'];
            }
        }
        $list['tmaFees'] = $total;
        $list['total_fee'] = $data['total_fee'];;
        $list['account_sub_head'] = $data['account_sub_head'];
        $list['id'] = $data['id'];
        return $list;
    }

    public static function getStudentTmaFeeByStudentId($studentId)
    {
        $list = [];
        $studentFeeModels = self::findByStudentId($studentId, [
            'module' => self::MODULE_TMA_FEE,
            'payStatus' => self::STATUS_PAID,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);
        if (empty($studentFeeModels)) {
            return $list;
        }

        $list['fees'] = 0;
        $list['applicationFees'] = 0;
        $list['totalFees'] = 0;
        foreach ($studentFeeModels as $studentFeeModel) {
            $feeDetails = StudentFeeDetail::findByStudentFeesId($studentFeeModel['id'], [
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            $list['totalFees'] += $studentFeeModel['total_fee'];

            foreach ($feeDetails as $key => $value) {
                if ($value['component_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list['applicationFees'] += $value['component_amount'];
                } else {
                    $list['fees'] += $value['component_amount'];
                }
            }
            $list['id'] = $studentFeeModel['id'];
        }
        return $list;
    }

    public static function calculateChangeDetailsFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $studentFeeModel = self::findByStudentId($studentId, [
            'module' => self::MODULE_REGISTRATION,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $totalFees = 0;
        $list = [];

        $list[FeeDetail::CHANGE_DETAIL_FEE][] = $amount = FeeDetail::CHANGE_DETAIL_FEE_AMOUNT;
        $list[FeeDetail::CHANGE_DETAIL_FEE][] = FeeDetail::CHANGE_DETAIL_FEE_AMOUNT;
        $list[FeeDetail::CHANGE_DETAIL_FEE][] = 1;
        $totalFees += $amount;

        $list[FeeDetail::APPLICATION_FORM_FEE][] = $amount = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = 1;
        $totalFees += $amount;

        $list['totalFees'] = $totalFees;

        if (!empty($list)) {
            $model = new StudentFee();
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_E_SERVICES;
            $model->total_fee = $list['totalFees'];
            $previousDetails = $studentModel->academic_year_code . ',' . $studentModel->stream_code . ',' . $studentModel->block_code . ',' . $studentModel->course_code;
            if (!empty($studentModel->reference_no)) {
                $previousDetails .= ',' . $studentModel->reference_no;
            }
            $temp = array();
            $temp['eservice_id'] = $params['eserviceType'];
            $temp['student_id'] = $studentModel->id;
            $temp['pay_status'] = $studentModel->pay_status;
            $temp['total_fee'] = 0;
            if (!empty($studentFeeModel)) {
                $temp['total_fee'] = $studentFeeModel['total_fee'];
            }
            $temp['previous_details'] = $previousDetails;
            $temp['updated_details'] = (string) $params['updated_details'];
            $studentEservices[] = $temp;
            $model->other_details = json_encode($studentEservices);

            $accountHeadArr = AccountHead::getEserviceAccountHeadData(Yii::$app->student->identity, [
                'eserviceId' => $params['eserviceType'],
            ]);
            if (empty($accountHeadArr)) {
                throw new \components\exceptions\AppException('Oops !! account head data is missing');
            }
            $model->account_head = $accountHeadArr['accountHead'];
            $model->account_sub_head = $accountHeadArr['accountSubHead'];
            if (in_array($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
                $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            } else {
                $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE);
            }
            $model->academic_year_code = $academicYearCode;

            if ($model->save()) {
                foreach ($list as $key => $value) {
                    if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                        $feeDetailsModel = new StudentFeeDetail();
                        $feeDetailsModel->student_fees_id = $model->id;
                        $feeDetailsModel->component_type = (string) $key;
                        $feeDetailsModel->component_amount = $value[0];
                        $feeDetailsModel->unit_rate = $value[1];
                        $feeDetailsModel->no_of_unit = $value[2];
                        $feeDetailsModel->save();
                    }
                }
                return [
                    'studentFeeId' => $model->id,
                    'totalFees' => $model->total_fee,
                ];
            }
        }
    }

    public static function calculateObeFee($studentId)
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $totalFees = 0;
        $list = [];
        $feeAmount = 300;
        if ($studentModel->course_code == Course::OBE_LEVEL_A) {
            $feeAmount = FeeDetail::LEVEL_A_FEE_AMOUNT;
        }
        if ($studentModel->course_code == Course::OBE_LEVEL_B) {
            $feeAmount = FeeDetail::LEVEL_B_FEE_AMOUNT;
        }
        if ($studentModel->course_code == Course::OBE_LEVEL_C) {
            $feeAmount = FeeDetail::LEVEL_C_FEE_AMOUNT;
        }

        $list[FeeDetail::REGISTRATION_FEE_PER_SUBJECT][] = $amount = $feeAmount;
        $list[FeeDetail::REGISTRATION_FEE_PER_SUBJECT][] = FeeDetail::CHANGE_DETAIL_FEE_AMOUNT;
        $list[FeeDetail::REGISTRATION_FEE_PER_SUBJECT][] = 1;
        $totalFees += $amount;

        $list[FeeDetail::APPLICATION_FORM_FEE][] = $amount = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = 1;
        $totalFees += $amount;

        $list['totalFees'] = $totalFees;

        return self::addFees($list, $studentModel);
    }

    public static function calculateChangeExamCentreFee($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        $accountHeadArr = AccountHead::getEserviceAccountHeadData($studentModel, [
            'eserviceId' => $params['eserviceType'],
        ]);
        if (empty($accountHeadArr)) {
            throw new \components\exceptions\AppException('Oops !! account head data is missing');
        }

        $model = self::findByStudentId($studentId, [
            'module' => self::MODULE_E_SERVICES,
            'accountHead' => AccountHead::TYPE_E_SERVICES,
            'accountSubHead' => $accountHeadArr['accountSubHead'],
            'payStatus' => self::STATUS_UNPAID,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $totalFees = 0;
        $list = [];

        $list[FeeDetail::CHANGE_EXAMC_ENTER][] = $amount = FeeDetail::CHANGE_EXAM_CENTER_FEE;
        $list[FeeDetail::CHANGE_EXAMC_ENTER][] = FeeDetail::CHANGE_EXAM_CENTER_FEE;
        $list[FeeDetail::CHANGE_EXAMC_ENTER][] = 1;
        $totalFees += $amount;

        $list[FeeDetail::APPLICATION_FORM_FEE][] = $amount = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = FeeDetail::ONLINE_PROCESSING_FEE;
        $list[FeeDetail::APPLICATION_FORM_FEE][] = 1;
        $totalFees += $amount;

        $list['totalFees'] = $totalFees;

        if (!empty($list)) {
            if (empty($model)) {
                $model = new StudentFee();
            }
            $model->student_id = $studentModel->id;
            $model->stream_code = $studentModel->stream_code;
            $model->module = self::MODULE_E_SERVICES;
            $model->total_fee = $list['totalFees'];
            $temp = array();
            $temp['eservice_id'] = $params['eserviceType'];
            $temp['student_id'] = $studentModel->id;
            $temp['pay_status'] = $studentModel->pay_status;
            $temp['total_fee'] = 0;
            $temp['media_id'] = $params['mediaId'];
            if (!empty($list['totalFees'])) {
                $temp['total_fee'] = $list['totalFees'];
            }
            $temp['previous_details'] = $params['currentExamCenter'];
            $temp['updated_details'] = (string) $params['changeExamCentre'];
            $temp['updatedRecords'] = $params['updatedRecords'];
            $studentEservices[] = $temp;
            $model->other_details = json_encode($studentEservices);
            $model->account_head = $accountHeadArr['accountHead'];
            $model->account_sub_head = $accountHeadArr['accountSubHead'];
            if (in_array($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
                $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
            } else {
                $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE);
            }
            $model->academic_year_code = $academicYearCode;

            if ($model->save()) {
                $feeDetails = StudentFeeDetail::findByStudentFeesId($model->id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                ]);
                if (!empty($feeDetails)) {
                    foreach ($feeDetails as $key => $value) {
                        $value->delete();
                    }
                }

                foreach ($list as $key => $value) {
                    if (array_key_exists($key, \common\models\FeeDetail::getFeeType())) {
                        $feeDetailsModel = new StudentFeeDetail();
                        $feeDetailsModel->student_fees_id = $model->id;
                        $feeDetailsModel->component_type = (string) $key;
                        $feeDetailsModel->component_amount = $value[0];
                        $feeDetailsModel->unit_rate = $value[1];
                        $feeDetailsModel->no_of_unit = $value[2];
                        $feeDetailsModel->save();
                    }
                }
                return [
                    'studentFeeId' => $model->id,
                    'totalFees' => $model->total_fee,
                ];
            }
        }
    }

    public static function calculateInternationalStudentFees($studentId)
    {
        $studentModel = Student::findById($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No Student Found with the given Id', 404);
        }

        // check last payment date
        if(!\common\models\BlockDate::isEligibleForPayment($studentId)){
            throw new AppException('Payment for Stream-'.$studentModel->stream_code. ', Block-'. substr($studentModel->block_code, -1) . ' and Academic Year-'. $studentModel->academic_year_code .' has been closed !!');
        }

        $fees = \common\models\Fee::findByKeys([
            'academicYearCode' => $studentModel->academic_year_code,
            'streamCode' => $studentModel->stream_code,
            'courseCode' => $studentModel->course_code,
            'admissionType' => $studentModel->admission_type,
            'blockCode' => $studentModel->block_code,
            'categoryId' => 0
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
            'resultCount' => 'all',
            'joinFee' => true
        ]);

        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }

        $subjects = \common\models\StudentSubject::getStudentSubject($studentModel->id, [
            'notToc' => 1,
        ]);
        $practicalSubjects = \common\models\StudentSubject::getStudentPracticalSubject($studentModel->id, [
            'notToc' => 1,
        ]);

        $previousSubjects = \common\models\StudentPreviousSubject::findByKeys($studentModel->id, [
            'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
            'resultCount' => 'all',
            'isToc' => 0,
        ]);
        $previousTocSubjects = \common\models\StudentPreviousSubject::findByKeys($studentModel->id, [
            'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
            'resultCount' => 'all',
            'isToc' => 1,
        ]);

        if (empty($subjects)) {
            throw new \components\exceptions\AppException('Subjects Not found !!');
        }
        $mainSubjectsCount = count($subjects);
        $previousSubjectsCount = count($previousSubjects);
        $previousTocSubjectsCount = count($previousTocSubjects);
        $practicalSubjectsCount = count($practicalSubjects);
        $changeSubjectCount = count(array_diff_key($subjects, $previousSubjects));
        $additionalSubjectCount = $mainSubjectsCount - 5;
        $totalSubjectCount = $mainSubjectsCount + $previousTocSubjectsCount;
        $lateDays = self::calculateLateDays($studentId);
        $countExamCenterChange = 0;
        $list = [];
        $totalFees = 0;
        $lateFees = 0;

        if ($studentModel->stream_code == Stream::STREAM_1CODE) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_MALE_FEE) {
                    $list[$value['fee_type']][] = $amount = ($value['amount']);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::GEN_CATEGORY_MALE_FEE_ADDITIONAL_SUBJECT && $additionalSubjectCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $additionalSubjectCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::LATE_FEE && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                    if ($lateFees === 0) {
                        $list[$value['fee_type']][] = $amount = $value['amount'];
                        $list[$value['fee_type']][] = $value['amount'];
                        $list[$value['fee_type']][] = 1;
                        $totalFees += $amount;
                        $lateFees = $amount;
                    }
                }
            }
        } elseif ($studentModel->stream_code == Stream::STREAM_2CODE) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type'] == FeeDetail::REGISTRATION_FEE_PER_SUBJECT) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $mainSubjectsCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::PUBLIC_EXAM_FEE_PER_SUBJECT && $mainSubjectsCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $mainSubjectsCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::PRACTICAL_FEE_PER_SUBJECT && $practicalSubjectsCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $practicalSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $practicalSubjectsCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::TOC_FEE_PER_SUBJECT && $previousTocSubjectsCount > 0) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $previousTocSubjectsCount;
                    $totalFees += $amount;
                }
                if ($value['fee_type'] == FeeDetail::ADDITIONAL_FEE_PER_SUBJECT && $changeSubjectCount > 0 && $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_NO) {
                    $list[$value['fee_type']][] = $amount = ($value['amount'] * $changeSubjectCount);
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = $changeSubjectCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type'] == FeeDetail::APPLICATION_FORM_FEE) {
                    $list[$value['fee_type']][] = $amount = $value['amount'];
                    $list[$value['fee_type']][] = $value['amount'];
                    $list[$value['fee_type']][] = 1;
                    $totalFees += $amount;
                }
            }
        }

        $list['totalFees'] = $totalFees;
        return self::addFees($list, $studentModel);
    }

    public static function registrationReviewPaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_BOI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            // \common\models\StudentFee::PAYMENT_MODE_ICICI, // icici is not to be used ( eazypay classic removal )
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function registrationInrPaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            // \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function registrationReviewOBEPaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function publicExamFeePaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_BOI,
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function recheckFeePaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            // \common\models\StudentFee::PAYMENT_MODE_ICICI, // icici is not to be used ( eazypay classic removal )
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function resultCorrectionFeesPaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            // \common\models\StudentFee::PAYMENT_MODE_ICICI, // icici is not to be used ( eazypay classic removal )
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function rebookPaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function shortFeePaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }

    public static function tmaFeePaymentMethods()
    {
        $paymentOptions = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC,
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE
        ];
        shuffle($paymentOptions);
        return $paymentOptions;
    }
}
