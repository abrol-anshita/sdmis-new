<?php

namespace common\models;

use Yii;
use common\models\base\StudentFee as BaseStudentFee;
use common\models\Student;
use common\models\Stream;
use common\models\caching\ModelCache;


class StudentFee extends BaseStudentFee
{

    const MODULE_ADMISSION = 'ADMISSION';
    const MODULE_REGISTRATION = 'REGISTRATION';
    const MODULE_SHORT_FEE = 'SHORT_FEE';
    const MODULE_E_SERVICES = 'E_SERVICES';
    const MODULE_RE_APPEAR = 'RE_APPEAR';
    const MODULE_ONDEMAND_BOOK = 'ONDEMAND_BOOK';
    
    const STATUS_PAID = 1;
    const STATUS_UNPAID = 0;
    
    const PAYMENT_MODE_UBI = 'UBI';
    const PAYMENT_MODE_IDBI = 'IDBI';
    const PAYMENT_MODE_ICICI = 'ICICI';
    const PAYMENT_MODE_HDFC = 'HDFC';
    const PAYMENT_MODE_CSC_WALLET = 'CSC';

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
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

        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function calculateLateDays()
    {
        $days = 0;
        $blockDateModel = \common\models\BlockDate::findByBlockCode(Yii::$app->student->identity->block_code, [
            'streamCode' => Yii::$app->student->identity->stream_code,
            'academicYearCode' => Yii::$app->student->identity->academic_year_code,
        ]);
        
        if(empty($blockDateModel)){
            throw new \components\exceptions\AppException('Block date data not found');
        }
        
        //Return late days = 0 if permanent and correspondance state are Kerala
        if(Yii::$app->student->identity->state_code == \common\models\location\State::KERALA_STATE 
                && Yii::$app->student->identity->cros_state_code == \common\models\location\State::KERALA_STATE){
            return $days;
        }
        
        $currentDateTimestamp = time();
        $endDateTimestamp = strtotime($blockDateModel['end_date']);
        
        $endDate = date('Y-m-d H:i:s',$endDateTimestamp);
        $currentDate = date('Y-m-d H:i:s',$currentDateTimestamp);
        
        $earlier = new \DateTime($endDate);
        $later = new \DateTime($currentDate);
        
        if($later < $earlier){
            return $days;
        }
        
        $days = (int)$later->diff($earlier)->format("%a");
        
        return $days;
    }
    
    public static function calculateStudentFees() {
        $fees = \common\models\Fee::findByKeys([
                    'academicYearCode' => Yii::$app->student->identity->academic_year_code,
                    'streamCode' => Yii::$app->student->identity->stream_code,
                    'courseCode' => Yii::$app->student->identity->course_code
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'all'
        ]);
        
        if (empty($feeDetail)) {
            throw new \components\exceptions\AppException('Fees Detail data Not found !!');
        }
        
        $subjects = \common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id);
        $practicalSubjects = \common\models\StudentSubject::getStudentPracticalSubject(Yii::$app->student->identity->id);

        $previousSubjects = \common\models\StudentPreviousSubject::findByKeys(Yii::$app->student->identity->id, [
                    'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
                    'resultCount' => 'all',
                    'isToc' => 0
        ]);
        $previousTocSubjects = \common\models\StudentPreviousSubject::findByKeys(Yii::$app->student->identity->id, [
                    'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
                    'resultCount' => 'all',
                    'isToc' => 1
        ]);
        
        $onDemandSubjects = \common\models\ExamOnDemand::findByStudentId(Yii::$app->student->identity->id, [
                    'resultCount' => 'all'
        ]);

        if (empty($subjects)) {
            throw new \components\exceptions\AppException('Subjects Not found !!');
        }
//        print"<pre>";var_dump($feeDetail);die;
        $mainSubjectsCount = count($subjects);
        $previousSubjectsCount = count($previousSubjects);
        $previousTocSubjectsCount = count($previousTocSubjects);
        $practicalSubjectsCount = count($practicalSubjects);
        $changeSubjectCount = count(array_diff_key($subjects, $previousSubjects));
        $additionalSubjectCount = $mainSubjectsCount - 5;
        $totalSubjectCount = $mainSubjectsCount + $previousTocSubjectsCount;
        $onDemandSubjectsCount = count($onDemandSubjects);
        $lateDays = self::calculateLateDays();
//        print"<pre>";var_dump($totalSubjectCount);die;
        $list = [];
        $totalFees = 0;
        $lateFees = 0;
        if(Yii::$app->student->identity->stream_code >= Stream::STREAM_3CODE && Yii::$app->student->identity->existing_learner == Student::IS_EXISTING_LEARNER_YES){
            $changeSubjectCount = 0;
        }
        if (Yii::$app->student->identity->stream_code == Stream::STREAM_1CODE) {
            if (Yii::$app->student->identity->part_admission == Student::IS_PART_ADMISSION_YES || $mainSubjectsCount < 5) {
                foreach ($feeDetail as $value) {
                    if ($value['fee_type_id'] == 'part_admission_registration_fee_per_subject') {
                        $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type_id'] == 'cost_of_course_material_per_subject') {
                        $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }

                    if ($value['fee_type_id'] == 'toc_fee_per_subject' && $previousTocSubjectsCount > 0) {
                        $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = $previousTocSubjectsCount;
                        $totalFees += $amount;
                    }
                    
                    if ($value['fee_type_id'] == 'application_form_fee') {
                        $list[$value['fee_type_id']][] = $amount = $value['amount'];
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = 1;
                        $totalFees += $amount;
                    }
                    
                    if ($value['fee_type_id'] == 'late_fee' && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                        if($lateFees === 0){
                            $list[$value['fee_type_id']][] = $amount = $value['amount'];
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = 1;
                            $totalFees += $amount;
                            $lateFees = $amount;
                        }
                    }
                }
                $list['totalFees'] = $totalFees;
//                print"<pre>";print_r($list);die;
                return self::addFees($list);
            } else {
                if(Yii::$app->student->identity->is_nepia == Student::IS_NEPIA_YES && Yii::$app->student->identity->is_army_ward == 0){
                    foreach ($feeDetail as $value) {
                        if ($value['fee_type_id'] == 'exempted_category_fee') {
                            $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = 1;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type_id'] == 'extemped_category_fee_additional_subject' && $additionalSubjectCount > 0) {
                            $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = $additionalSubjectCount;
                            $totalFees += $amount;
                        }
                        
                        if ($value['fee_type_id'] == 'toc_fee_per_subject' && $previousTocSubjectsCount > 0) {
                            $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = $previousTocSubjectsCount;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type_id'] == 'application_form_fee') {
                            $list[$value['fee_type_id']][] = $amount = $value['amount'];
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = 1;
                            $totalFees += $amount;
                        }
                        
                        if ($value['fee_type_id'] == 'late_fee' && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                            if($lateFees === 0){
                                $list[$value['fee_type_id']][] = $amount = $value['amount'];
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                                $lateFees = $amount;
                            }
                        }
                    }
                }else{
                    foreach ($feeDetail as $value) {
                        if(Yii::$app->student->identity->disability_id != 33 || Yii::$app->student->identity->is_exserviceman != Student::IS_EX_SERVICEMAN_NO){
                            if ($value['fee_type_id'] == 'exempted_category_fee') {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                            }
                            
                            if ($value['fee_type_id'] == 'extemped_category_fee_additional_subject' && $additionalSubjectCount > 0) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }
                        }else{
                            if ($value['fee_type_id'] == 'gen_category_male_fee' && Yii::$app->student->identity->gender == 'male' 
                                && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'gen_category_female_fee' && Yii::$app->student->identity->gender == 'female' 
                                    && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'gen_category_female_fee' && Yii::$app->student->identity->gender == 'transgender' 
                                    && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'exempted_category_fee' 
                                    && !in_array(Yii::$app->student->identity->social_class_id, [1, 4])) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount']);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'gen_category_male_fee_additional_subject' && $additionalSubjectCount > 0 
                                    && Yii::$app->student->identity->gender == 'male' 
                                    && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'gen_category_female_fee_addtional_subject' && $additionalSubjectCount > 0 
                                    && Yii::$app->student->identity->gender == 'female' 
                                    && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'gen_category_female_fee_addtional_subject' && $additionalSubjectCount > 0 
                                    && Yii::$app->student->identity->gender == 'transgender' 
                                    && (Yii::$app->student->identity->social_class_id == 1 || Yii::$app->student->identity->social_class_id == 4)) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }

                            if ($value['fee_type_id'] == 'extemped_category_fee_additional_subject' && $additionalSubjectCount > 0 
                                    && !in_array(Yii::$app->student->identity->social_class_id, [1, 4])) {
                                $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $additionalSubjectCount);
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = $additionalSubjectCount;
                                $totalFees += $amount;
                            }
                        }
                        
                        
                        if ($value['fee_type_id'] == 'toc_fee_per_subject' && $previousTocSubjectsCount > 0) {
                            $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = $previousTocSubjectsCount;
                            $totalFees += $amount;
                        }

                        if ($value['fee_type_id'] == 'application_form_fee') {
                            $list[$value['fee_type_id']][] = $amount = $value['amount'];
                            $list[$value['fee_type_id']][] = $value['amount'];
                            $list[$value['fee_type_id']][] = 1;
                            $totalFees += $amount;
                        }
                        if ($value['fee_type_id'] == 'late_fee' && $lateDays > 0 && $lateDays <= $value['no_of_days']) {
                            if($lateFees === 0){
                                $list[$value['fee_type_id']][] = $amount = $value['amount'];
                                $list[$value['fee_type_id']][] = $value['amount'];
                                $list[$value['fee_type_id']][] = 1;
                                $totalFees += $amount;
                                $lateFees = $amount;
                            }
                        }
                    }
                }
                
                $list['totalFees'] = $totalFees;
//                print"<pre>";var_dump($additionalSubjectCount, $list);die;
                return self::addFees($list);
            }
        } elseif (Yii::$app->student->identity->stream_code == Stream::STREAM_2CODE 
                || Yii::$app->student->identity->stream_code == Stream::STREAM_3CODE 
                || Yii::$app->student->identity->stream_code == Stream::STREAM_4CODE) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type_id'] == 'registration_fee_per_subject' && Yii::$app->student->identity->existing_learner != 1) {
                    $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $mainSubjectsCount;
                    $totalFees += $amount;
                }
                
                if(in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
                    if ($value['fee_type_id'] == 'exam_fee_per_subject' && $onDemandSubjectsCount > 0) {
                        $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $onDemandSubjectsCount);
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = $onDemandSubjectsCount;
                        $totalFees += $amount;
                    }
                }else{
                    if ($value['fee_type_id'] == 'exam_fee_per_subject' && $mainSubjectsCount > 0) {
                        $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $mainSubjectsCount);
                        $list[$value['fee_type_id']][] = $value['amount'];
                        $list[$value['fee_type_id']][] = $mainSubjectsCount;
                        $totalFees += $amount;
                    }
                }
                
                if ($value['fee_type_id'] == 'practical_fee_per_subject' && $practicalSubjectsCount > 0) {
                    $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $practicalSubjectsCount);
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $practicalSubjectsCount;
                    $totalFees += $amount;
                }

                if ($value['fee_type_id'] == 'toc_fee_per_subject' && $previousTocSubjectsCount > 0) {
                    $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $previousTocSubjectsCount);
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $previousTocSubjectsCount;
                    $totalFees += $amount;
                }
                if ($value['fee_type_id'] == 'additional_fee_per_subject' && $changeSubjectCount > 0) {
                    $list[$value['fee_type_id']][] = $amount = ($value['amount'] * $changeSubjectCount);
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $changeSubjectCount;
                    $totalFees += $amount;
                }
                if ($value['fee_type_id'] == 'application_form_fee') {
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = 1;
                    $totalFees += $value['amount'];
                }
            }
            $list['totalFees'] = $totalFees;
//            print"<pre>";print_r($list);die;
            return self::addFees($list);
        }
    }

    public static function addFees($feesData = []) {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = self::find()->where(['student_id' => Yii::$app->student->identity->id,
                    'module' => self::MODULE_REGISTRATION,
        ])->one();
        if (!empty($model) && $model->status == self::STATUS_PAID) {
            throw new \components\exceptions\AppException('You have already paid fees !!');
        }
        if (empty($model)) {
            $model = new StudentFee();
            $model->student_id = Yii::$app->student->identity->id;
            $model->stream_code = Yii::$app->student->identity->stream_code;
            $model->module = self::MODULE_REGISTRATION;
            
        }
        $model->total_fee = $feesData['totalFees'];
        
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
                    $feeDetailsModel->component_type = $key;
                    $feeDetailsModel->component_amount = $value[0];
                    $feeDetailsModel->unit_rate = $value[1];
                    $feeDetailsModel->no_of_unit = $value[2];
                    $feeDetailsModel->save();
                }
            }
            return true;
        }
    }

    public static function getStudentFees() 
    {
        $list = [];
        $data = self::findByStudentId(Yii::$app->student->identity->id, [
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
            if($value['component_type'] == 'application_form_fee'){
                $list['applicationFees'] = $value['component_amount'];
            }else{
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
            if($value['component_type'] == 'application_form_fee'){
                $list['applicationFees'] = $value['component_amount'];
            }else{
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
            'payStatus' => 0
        ]);
        if($data){
            return true;
        }
        return false;
    }
    
    public static function calculateReAppearStudentFees($subjectCode, $params = []) {
        $fees = \common\models\Fee::findByKeys([
                    'academicYearCode' => Yii::$app->student->identity->academic_year_code,
                    'streamCode' => Yii::$app->student->identity->stream_code,
                    'courseCode' => Yii::$app->student->identity->course_code
        ]);
        
        $moduleType = (isset($params['moduleType'])) ? $params['moduleType'] : '';

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees data Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'all'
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

//        print"<pre>";var_dump($totalSubjectCount);die;
        $list = [];
        $totalFees = 0;
        $lateFees = 0;
        if (Yii::$app->student->identity->stream_code == 3 || Yii::$app->student->identity->stream_code == 4) {
            foreach ($feeDetail as $value) {
                
                if ($value['fee_type_id'] == 'exam_fee_per_subject') {
                    $list[$value['fee_type_id']][] = $amount = $value['amount'];
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = 1;
                    $totalFees += $amount;
                }

                if ($value['fee_type_id'] == 'practical_fee_per_subject' && $subject->is_practical == Subject::IS_PRACTICAL_YES) {
                    $list[$value['fee_type_id']][] = $amount = $value['amount'];
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = 1;
                    $totalFees += $amount;
                }

                if ($value['fee_type_id'] == 'application_form_fee') {
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = $value['amount'];
                    $list[$value['fee_type_id']][] = 1;
                    $totalFees += $value['amount'];
                }
            }
            $list['totalFees'] = $totalFees;

            if (empty($list)) {
                throw new \components\exceptions\AppException('No fee data found !!');
            }
            
            $model = new StudentFee();
            $model->student_id = Yii::$app->student->identity->id;
            $model->stream_code = Yii::$app->student->identity->stream_code;
            $model->module = (!empty($moduleType)) ? $moduleType : self::MODULE_RE_APPEAR;
            $model->total_fee = $list['totalFees'];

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
                        $feeDetailsModel->component_type = $key;
                        $feeDetailsModel->component_amount = $value[0];
                        $feeDetailsModel->unit_rate = $value[1];
                        $feeDetailsModel->no_of_unit = $value[2];
                        $feeDetailsModel->save();
                    }
                }
                return $model;
            }
        }
    }
    
    public static function otherFeeComponentName($module)
    {
        $modulesList = [
            self::MODULE_SHORT_FEE => 'Short Fee',
            self::MODULE_E_SERVICES => 'E Service',
            self::MODULE_RE_APPEAR => 'Re Appear'
        ];
        return (isset($modulesList[$module])) ? $modulesList[$module] : '';
    }
    
    public static function addEserviceFees($feesData = []) {
        if (empty($feesData)) {
            throw new \components\exceptions\AppException('No fee data found !!');
        }
        $model = new StudentFee();
        $model->student_id = Yii::$app->student->identity->id;
        $model->stream_code = Yii::$app->student->identity->stream_code;
        $model->module = self::MODULE_E_SERVICES;
        $model->total_fee = $feesData['totalFees'];
        $model->other_details = $feesData['otherDetails'];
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
                    $feeDetailsModel->save();
                }
            }
            return $model->id;
        }
    }
    
    
     public static function processAfterPayment($studentFeeId)
    {
        $studentFeesModel = StudentFee::findById($studentFeeId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (!empty($studentFeesModel)) {
            $studentFeesModel->status = StudentFee::STATUS_PAID;
            $studentFeesModel->save(TRUE, ['status']);
        }
        
        return TRUE;
    }

}
