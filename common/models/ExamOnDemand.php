<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\base\ExamOnDemand as BaseExamOnDemand;
use common\models\caching\ModelCache;

/**
 * Description of ExamOnDemand
 *
 * @author Pawan Kumar
 */
class ExamOnDemand extends BaseExamOnDemand
{

    public $totalStudent;
    public $hash_password;
    public $from_date;
    public $to_date;

    const TYPE_CONFIRMED = 'confirmed';
    const TYPE_RE_APPEAR = 'RE_APPEAR';
    const TYPE_ONDEMAND_BOOK = 'ONDEMAND_BOOK';
    const BLOCK_DAYS = 15;

    public static function primaryKey()
    {
        return ['exam_center_code', 'student_id', 'subject_code', 'confirm_date'];
    }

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
                'attributes' => ['attendance', 'remarks','academic_year_code','block_code','exam_center_code','student_id','subject_code','proposed_date','confirm_date','qr_attendance','unfair_type','practical_centre_code','practical_date','is_appear']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'attendance' => 'cleanEncodeUTF8',
                        'remarks' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'proposed_date' => 'cleanEncodeUTF8',
                        'confirm_date' => 'cleanEncodeUTF8',
                        'qr_attendance' => 'cleanEncodeUTF8',
                        'unfair_type' => 'cleanEncodeUTF8',
                        'practical_centre_code' => 'cleanEncodeUTF8',
                        'practical_date' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'attendance' => 'cleanEncodeUTF8',
                        'remarks' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'proposed_date' => 'cleanEncodeUTF8',
                        'confirm_date' => 'cleanEncodeUTF8',
                        'qr_attendance' => 'cleanEncodeUTF8',
                        'unfair_type' => 'cleanEncodeUTF8',
                        'practical_centre_code' => 'cleanEncodeUTF8',
                        'practical_date' => 'cleanEncodeUTF8',
                        'is_appear' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }
        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['practicalCentreCode'])) {
            $modelAQ->andWhere($tableName . '.practical_centre_code =:practicalCentreCode', [':practicalCentreCode' => $params['practicalCentreCode']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['inStudentId'])) {
            $modelAQ->andWhere(['IN', $tableName . '.student_id', $params['inStudentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['confirmDate'])) {
            $modelAQ->andWhere($tableName . '.confirm_date =:confirmDate', [':confirmDate' => $params['confirmDate']]);
        }

        if (isset($params['gtEqFromDate'])) {
            $modelAQ->andWhere($tableName . '.confirm_date >= :gtEqFromDate', [':gtEqFromDate' => $params['gtEqFromDate']]);
        }

        if (isset($params['lsEqToDate'])) {
            $modelAQ->andWhere($tableName . '.confirm_date <= :lsEqToDate', [':lsEqToDate' => $params['lsEqToDate']]);
        }

        if(isset($params['isNotPracticalAssign'])){
            $modelAQ->andWhere($tableName . '.practical_centre_code IS NULL');
        }

        if(isset($params['isPracticalAssign'])){
            $modelAQ->andWhere($tableName . '.practical_centre_code IS NOT NULL');
        }

        if (isset($params['joinSubject'])) {
            $modelAQ->innerJoin('subject', 'subject.code = exam_on_demand.subject_code');

            if (isset($params['joinCourse'])) {
                $modelAQ->innerJoin('course', 'course.code = subject.course_code');
            }

            if(isset($params['course']) && !empty($params['course'])){
                $modelAQ->andWhere('course.code = :course', [':course' => $params['course']]);
            }
            

            if(isset($params['courseCode']) && !empty($params['courseCode'])){
                $modelAQ->andWhere('subject.course_code = :courseCode', [':courseCode' => $params['courseCode']]);
            }

            if (isset($params['subjectIsPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['subjectIsPractical']]);
            }
        }

        if (isset($params['joinExaminationPaper'])) {
            $modelAQ->innerJoin('examination_paper', 'examination_paper.subject_code = exam_on_demand.subject_code');
        }

        if (isset($params['joinExamCenter'])) {
            $modelAQ->innerJoin('exam_center', 'exam_center.code = exam_on_demand.exam_center_code');
        }

        if (isset($params['joinExamCentrePractical'])) {
            $modelAQ->innerJoin('exam_centre_practical', 'exam_centre_practical.code = exam_on_demand.practical_centre_code');
        }

        if(isset($params['examCenterRegional'])){
            $modelAQ->andWhere('exam_center.regional_code = :examCenterRegional', [':examCenterRegional' => $params['examCenterRegional']]);
        }

        if (isset($params['isStudentFirstExamBelongTheseDates'])) {
            $subModelAQ = ExamOnDemand::find()
                    ->select(['student_id'])
                    ->where('confirm_date < :confirmDate', [':confirmDate' => $params['isStudentFirstExamBelongTheseDates']])
                    ->andWhere('confirm_date IS NOT NULL');

            $modelAQ->andWhere(['NOT IN', 'exam_on_demand.student_id', $subModelAQ]);
        }

        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = exam_on_demand.student_id');

            if (isset($params['applicationStatus'])) {
                $modelAQ->andWhere('student.application_status =:applicationStatus', [':applicationStatus' => $params['applicationStatus']]);
            }

            if (isset($params['inApplicationStatus'])) {
                $modelAQ->andWhere(['IN', 'student.application_status', $params['inApplicationStatus']]);
            }

            if (isset($params['payStatus'])) {
                $modelAQ->andWhere('student.pay_status =:payStatus', [':payStatus' => $params['payStatus']]);
            }

            if (isset($params['studentStatus'])) {
                $modelAQ->andWhere('student.is_active =:studentStatus', [':studentStatus' => $params['studentStatus']]);
            }

            if (isset($params['studentIsDeleted'])) {
                $modelAQ->andWhere('student.is_deleted =:studentIsDeleted', [':studentIsDeleted' => $params['studentIsDeleted']]);
            }

            if (isset($params['enrollmentIsNotNull'])) {
                $modelAQ->andWhere('student.enrollment_no IS NOT NULL');
            }

            if (isset($params['joinRegionalCenter'])) {
                $modelAQ->innerJoin('regional', 'regional.code = student.regional_code');
            }

            if (isset($params['studentStreamCode'])) {
                $modelAQ->andWhere('student.stream_code =:studentStreamCode', [':studentStreamCode' => $params['studentStreamCode']]);
            }

            if (isset($params['joinStudentPreviousSubject'])) {
                $modelAQ->innerJoin('student_previous_subject', 'student_previous_subject.student_id = student.id');
                if (isset($params['isToc'])) {
                    $modelAQ->andWhere('student_previous_subject.is_transfer_of_credit = :isToc', [':isToc' => $params['isToc']]);
                }
            }

            if (isset($params['joinPreviousBoard'])) {
                $modelAQ->{$params['joinPreviousBoard']}('board', 'board.code = student.previous_board');
            }

            if (isset($params['existingLearner'])) {
                $modelAQ->andWhere('student.existing_learner =:existingLearner', [':existingLearner' => $params['existingLearner']]);
            }
        }

        if (isset($params['inMonthYearDates'])) {
            $modelAQ->andWhere(['IN', new \yii\db\Expression('DATE_FORMAT(`confirm_date`,"%m-%Y")'), $params['inMonthYearDates']]);
        }


        if (isset($params['monthlyDate'])) {
            $modelAQ->andWhere(new \yii\db\Expression('MONTH(' . $tableName . '.confirm_date)') . '=' . new \yii\db\Expression('MONTH("' . $params['monthlyDate'] . '")'));
        }

        if (isset($params['yearlyDate'])) {
            $modelAQ->andWhere('YEAR(' . $tableName . '.confirm_date) = YEAR("' . $params['yearlyDate'] . '")');
        }

        if (isset($params['confirmFromDate'])) {
            $modelAQ->andWhere(['>=', $tableName . '.confirm_date', date('Y-m-d', strtotime($params['confirmFromDate']))]);
        }

        if (isset($params['confirmToDate'])) {
            $modelAQ->andWhere(['<=', $tableName . '.confirm_date', date('Y-m-d', strtotime($params['confirmToDate']))]);
        }

        if (isset($params['proposedFromDate'])) {
            $modelAQ->andWhere(['>=', $tableName . '.proposed_date', date('Y-m-d', strtotime($params['proposedFromDate']))]);
        }

        if (isset($params['confirmIsNull'])) {
            $modelAQ->andWhere([$tableName . '.confirm_date' => null]);
        }
        if (isset($params['confirmDateIsNotNull'])) {
            $modelAQ->andWhere($tableName . '.confirm_date IS NOT NULL');
        }

        if (isset($params['groupBy'])) {
            $modelAQ->groupBy($params['groupBy']);
        }

        if (isset($params['pagination'])) {
            return $modelAQ;
        }

        // echo $modelAQ->createCommand()->rawSql; die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examCenterCode' => $examCenterCode], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        // echo "<pre>"; print_r($params); die;
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }

    public static function groupByMonthlyExamCalendar($dates)
    {
        $params = [
            'selectCols' => [
                'exam_on_demand.*', 'subject.name', 'course.name AS courseName', 'course.code AS courseCode'
            ],
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'inMonthYearDates' => $dates,
            'groupBy' => 'subject_code,confirm_date',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        return self::findByParams($params);
    }

    public static function checkTodayExam($examCenterCode, $params = [])
    {
        $today = date('Y-m-d');
        $queryParams = [
            'confirmDate' => $today
        ];

        return self::findByExamCenterCode($examCenterCode, \yii\helpers\ArrayHelper::merge($params, $queryParams));
    }

    public static function getStudentExamDates($centerCode)
    {
        $data = self::find()
                ->select('exam_on_demand.*, subject.name')
                ->leftJoin('subject', 'exam_on_demand.subject_code = subject.code')
                ->where('exam_on_demand.exam_center_code=:centerCode', [':centerCode' => $centerCode])
                ->andWhere('exam_on_demand.student_id=:studentId', [':studentId' => Yii::$app->student->identity->id])
                ->orderBy(['exam_on_demand.proposed_date' => SORT_ASC])
                ->asArray()
                ->all();
        $list = [];
        if ($data !== NULL) {
            foreach ($data as $value) {
                $list[$value['proposed_date']] = [$value['subject_code'], $value['name'] . '-' . $value['subject_code'],];
            }
        }
        return $list;
    }

    public static function findByConfirmDate($date, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['confirmDate' => $date], $params));
    }

    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }

    public static function getSelectedCenters($studentId, $params = [])
    {
        $data = self::find()
                ->select('exam_on_demand.*, subject.name as subjectName, exam_center.name, exam_center.address, exam_center.address1, exam_center.address2')
                ->leftJoin('exam_center', 'exam_on_demand.exam_center_code = exam_center.code')
                ->leftJoin('subject', 'exam_on_demand.subject_code = subject.code')
                ->where('exam_on_demand.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('subject.on_demand=:onDemand', [':onDemand' => Subject::IS_ON_DEMAND_YES])
                ->orderBy(['exam_on_demand.proposed_date' => SORT_ASC])
                ->asArray()
                ->all();
        if (!empty($data)) {
            return $data;
        }
        return [];
    }

    /**
     * Calculates exam center calendar seats after payment.
     * @param type $studentId
     * @return boolean
     */
    public static function calculateSeats($studentId)
    {
        $studentData = Student::findById($studentId);
        $streamCode = $studentData['stream_code'];
        if ($studentData['stream_code'] < Stream::STREAM_3CODE) {
            $streamCode = $studentData['course_code'] == Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
        }
        $studentModel = StudentExamOndemand::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            return FALSE;
        }

        foreach ($studentModel as $student) {
            $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($student->exam_center_code, [
                        'date' => $student->proposed_date,
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (!empty($examCenterCalendarModel)) {
                $seatAvailable = $examCenterCalendarModel->seats_available;
                $seatConsumed = $examCenterCalendarModel->seats_consume;
                if ($examCenterCalendarModel->seats_available > $examCenterCalendarModel->seats_consume) {
                    $examCenterCalendarModel->seats_consume += 1;
                    $examCenterCalendarModel->save(TRUE, ['seats_consume']);
                }

                $examOnDemand = new ExamOnDemand();
                $examOnDemand->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
                $examOnDemand->block_code = \common\models\Block::getActiveBlock($streamCode);
                $examOnDemand->exam_center_code = $student->exam_center_code;
                $examOnDemand->student_id = $student->student_id;
                $examOnDemand->subject_code = $student->subject_code;
                $examOnDemand->proposed_date = $student->proposed_date;
                if ($seatAvailable > $seatConsumed) {
                    $examOnDemand->confirm_date = $student->proposed_date;
                }
                if ($examOnDemand->save()) {
                    $student->delete();
                }
            }
        }

        return TRUE;
    }

    public static function confirmedExamDate($params = [])
    {

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $studentData = Student::findById($params['studentId']);
            $streamCode = $studentData['stream_code'];
            if ($studentData['stream_code'] < Stream::STREAM_3CODE) {
                $streamCode = $studentData['course_code'] == Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
            }

            $studentModel = self::findByStudentId($params['studentId'], [
                        'resultCount' => caching\ModelCache::RETURN_ONE,
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
                        'confirmIsNull' => true,
                        'subjectCode' => $params['subjectCode']
            ]);

            if (empty($studentModel)) {
                return ['status' => 0, 'message' => 'Invalid Student!!'];
            }

            $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($params['examCenterCode'], [
                        'date' => $params['proposeDate'],
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if (!empty($examCenterCalendarModel)) {
                if ($examCenterCalendarModel->seats_available > $examCenterCalendarModel->seats_consume) {
                    $examCenterCalendarModel->seats_consume += 1;
                    if ($examCenterCalendarModel->save(TRUE, ['seats_consume'])) {
                        $studentModel->confirm_date = $studentModel->proposed_date = $params['proposeDate'];
                        $studentModel->exam_center_code = $params['examCenterCode'];
                        $studentModel->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
                        $studentModel->block_code = \common\models\Block::getActiveBlock($streamCode);
                        
//                        if($studentData['is_nta']){
//                            $studentModel->academic_year_code = \common\models\AcademicYear::ACADEMIC_YEAR_2020;
//                            $studentModel->block_code = ($streamCode == Stream::STREAM_3CODE) ? Block::STREAM_3BLOCK_1_CODE : Block::STREAM_4BLOCK_1_CODE;
//                        }
                        
                        $studentModel->save(TRUE);
                    }
                }
                else {
                    return ['status' => 0, 'message' => 'Seats not available!!'];
                }
            }

            $transaction->commit();

            return [
                'status' => 1,
                'type' => self::TYPE_CONFIRMED,
                'message' => 'subject saved !!'
            ];
        }
        catch (\Exception $ex) {
            $transaction->rollBack();

            return [
                'status' => 0,
                'message' => 'Invalid Exception!!'
            ];
        }
    }

    /**
     * Validates On Demand Student Data before pay.
     * @param type $studentId
     * @throws \components\exceptions\AppException
     */
    public static function checkStudentExamSubjects($studentId)
    {
        $studentModel = Student::findById($studentId, [
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        $subjects = StudentSubject::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        if (empty($subjects)) {
            throw new \components\exceptions\AppException('No subjects found !!');
        }

        $mainSubjectCodes = \yii\helpers\ArrayHelper::getColumn($subjects, 'subject_code');
        $examSubjects = ExamOnDemand::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);

        if (empty($examSubjects)) {
            throw new \components\exceptions\AppException('No exam dates found !!');
        }

        $examSubjectCodes = \yii\helpers\ArrayHelper::getColumn($examSubjects, 'subject_code');
        $result = array_diff($mainSubjectCodes, $examSubjectCodes);

        // NOTE::  CurrentDatePlusSixDays logic is commented as dates will be mapped to subjects 
        // if ($studentModel->existing_learner === Student::IS_EXISTING_LEARNER_YES) {
        //     $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['existing.learner.exam.date']));
        // }
        // else {
        //     $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['nonexisting.learner.exam.date']));
        // }

        // $formattedCurrentDatePlusSixDays = date('d-m-Y', strtotime($currentDatePlusDays));
        foreach ($examSubjects as $key => $examSubject) {
            // if ($examSubject['proposed_date'] < $currentDatePlusDays) {
            //     throw new \components\exceptions\AppException("Please change your exam dates. You can take dates after "
            //     . "{$formattedCurrentDatePlusSixDays}");
            // }

            $examCenterCalendarModel = ExamCenterCalendar::findByExamCenterCode($examSubject['exam_center_code'], [
                        'date' => $examSubject['proposed_date']
            ]);

            if (empty($examCenterCalendarModel)) {
                throw new \components\exceptions\AppException('Exam center calender not found', 404);
            }

            $formattedProposedDate = date('d-m-Y', strtotime($examSubject['proposed_date']));
            if ($examCenterCalendarModel['seats_available'] <= $examCenterCalendarModel['seats_consume']) {
                throw new \components\exceptions\AppException("Exam center seats has been filled on {$formattedProposedDate} Please change your exam dates", 404);
            }
        }
    }

    public static function findByFromDateAndToDate($fromDate, $toDate, $params = [])
    {
        $queryParams = [
            'gtEqFromDate' => $fromDate,
            'lsEqToDate' => $toDate,
        ];

        return ExamOnDemand::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
    }

    /**
     * Add record after Reappear Payment success
     * @param type $requestData
     */
    public static function addReappearRecord($studentId, $params = [])
    {
        try {

            $studentModel = Student::findById($studentId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if (empty($studentModel)) {
                throw new \components\exceptions\AppException("Oops! You trying to access student doesn't exist or deleted.");
            }

            $studentSubjects = StudentSubject::getStudentSubject($studentId);
            // if existing subject add in studentSubject model
            if (!array_key_exists($params['subjectCode'], $studentSubjects)) {
                (new StudentSubject)->saveRecord($params);
            }

            $examCenterCalendarData = \common\models\ExamCenterCalendar::findByExamCenterCode($params['examCenterCode'], [
                'joinExamCenterCalendarDetail' => 'innerJoin',
                'date' => $params['proposeDate'],
                'examCenterCalendarDetailSubjectCode' => $params['subjectCode'],
            ]);
            
            if (empty($examCenterCalendarData)) {
                throw new \components\exceptions\AppException("Oops! Date is not valid for the selected subject code.");
            }

            (new ExamOnDemand)->saveRecord($params);

            // update confirm date
            \common\models\ExamOnDemand::confirmedExamDate($params);
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return TRUE;
    }

    /**
     * save record
     * @param type $data
     * @return boolean
     * @throws \Exception
     * @throws \components\exceptions\AppException
     */
    public function saveRecord($data)
    {

        try {
            $studentModel = Student::findById($data['studentId']);
            $streamCode = $studentModel['stream_code'];
            if ($studentModel['stream_code'] < Stream::STREAM_3CODE) {
                $streamCode = $studentModel['course_code'] == Course::SECONDARY ? Stream::STREAM_3CODE : Stream::STREAM_4CODE;
            }
            $examOnDemandExists = ExamOnDemand::find()
                    ->where([
                        'exam_center_code' => $data['examCenterCode'],
                        'student_id' => $data['studentId'],
                        'proposed_date' => $data['proposeDate'],
                        'subject_code' => $data['subjectCode']
                    ])
                    ->exists();
            if ($examOnDemandExists) {
                return;
            }

            $model = new ExamOnDemand;
            $model->exam_center_code = $data['examCenterCode'];
            $model->student_id = $data['studentId'];
            $model->subject_code = $data['subjectCode'];
            $model->proposed_date = $data['proposeDate'];
            $model->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
            $model->block_code = \common\models\Block::getActiveBlock($streamCode);
            
            // Only for NTA ODE Book
//            if($studentModel['is_nta']){
//                $model->academic_year_code = \common\models\AcademicYear::ACADEMIC_YEAR_2020;
//                $model->block_code = ($streamCode == Stream::STREAM_3CODE) ? Block::STREAM_3BLOCK_1_CODE : Block::STREAM_4BLOCK_1_CODE;
//            }
            // Only for NTA ODE Book
            
            
            if (!empty($data['confirmDate'])) {
                $confirmDateExists = ExamOnDemand::find()->where([
                            'student_id' => $data['studentId'],
                            'confirm_date' => $data['confirmDate'],
                        ])->exists();

                if ($confirmDateExists) {
                    return;
                }
                $model->confirm_date = $data['confirmDate'];
            }
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
            StudentSubject::updateOnExamFee($model->student_id, $model->subject_code);
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
    }

    public static function checkConfirmDate($studentId)
    {
        $examDateModels = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        if (empty($examDateModels)) {
            return false;
        }
        foreach ($examDateModels as $examDateModel) {
            if (!empty($examDateModel['confirm_date'])) {
                return true;
                break;
            }
        }
        return false;
    }

    public static function checkEserviceChangeValidity($studentId)
    {
        $currentDate = date('Y-m-d');
        $examDateModels = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'confirmToDate' => $currentDate
        ]);
        if (empty($examDateModels)) {
            return true;
        }
        return false;
    }

    public static function checkEserviceCorrectionValidity($studentId, $params)
    {
        $activeBlock = Block::getActiveBlock($params['streamCode']);
        $currentAcademicYear = AcademicYear::getActiveAcademicYearCode($params['streamCode']);
        $blockDateModel = BlockDate::findByStreamCode($params['streamCode'], [
                    'blockCode' => $activeBlock,
                    'academicYearCode' => $currentAcademicYear,
                    'selectCols' => array('start_date', 'end_date')
        ]);
        $startDate = $blockDateModel['start_date'];
        $currentDate = date('Y-m-d');
        $examDateModels = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL,
                    'confirmToDate' => $currentDate,
                    'confirmFromDate' => $startDate
        ]);

        if (empty($examDateModels)) {
            return true;
        }
        return false;
    }

    public static function IncreaseSeatAfterRejection($studentId, $params = [])
    {
        $models = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        foreach ($models as $key => $model) {
            $calenderModel = ExamCenterCalendar::findByExamCenterCode($model['exam_center_code'], [
                        'date' => $model['confirm_date'],
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (!empty($calenderModel) && !empty($calenderModel->seats_consume)) {
                $calenderModel->seats_consume -= 1;
                $calenderModel->save(true, ['seats_consume']);
            }
        }
    }
    
    public static function getExamDate($studentId, $params = [])
    {
        if(empty($params['accountSubHead']) || empty($params['examYear'])){
            return NULL;
        }
        
        $month = substr($params['accountSubHead'], 3, 2);
        $block = substr($params['accountSubHead'], 2, 1);
        if($block == 1){
            $confirFromDate = $params['examYear']. '-' .$month. '-' .'01';
            $confirToDate = $params['examYear']. '-' . $month. '-' .'15';
        }elseif ($block == 2) {
            $confirFromDate = $params['examYear']. '-' .$month. '-'. '16';
            $confirToDate = date("Y-m-t", strtotime($confirFromDate));
        }
        
        $odeRecords = self::findByStudentId($studentId, [
            'subjectCode' => $params['subjectCode'],
            'confirmFromDate' => $confirFromDate,
            'confirmToDate' => $confirToDate,
            'confirmDateIsNotNull' => true
        ]);
        
        if(empty($odeRecords)){
            
            //if records get empty for any block then check the next block
            $nextBlock = $block == 1 ? 2 : 1;

            if($nextBlock == 1){
                $confirFromDate = $params['examYear']. '-' .$month. '-' .'01'; 
                $confirToDate = $params['examYear']. '-' . $month. '-' .'15';
            }elseif ($nextBlock == 2) {
                $confirFromDate = $params['examYear']. '-' .$month. '-'. '16';
                $confirToDate = date("Y-m-t", strtotime($confirFromDate));
            }
             
            $odeRecords = self::findByStudentId($studentId, [
                'subjectCode' => $params['subjectCode'],
                'confirmFromDate' => $confirFromDate,
                'confirmToDate' => $confirToDate,
                'confirmDateIsNotNull' => true
            ]);
            if(empty($odeRecords)){
                return NULL;
            }
        }
        
        return $odeRecords['confirm_date'];
    }

    public static function getExamCentreDropdown($params =[])
    {
        $queryParams = [
            'selectCols' => [
                'exam_center.code', 
                'exam_center.name'
            ],
            'groupBy' => ['exam_on_demand.exam_center_code'],
            'joinExamCenter' => true,
            'orderBy' => ['exam_center.code' => SORT_ASC],
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $examCenterList = [];
        $examCenterData = self::findByParams(ArrayHelper::merge($params, $queryParams));
        if(!empty($examCenterData)){
            foreach($examCenterData as $examCenter)
            $examCenterList[$examCenter['code']] = $examCenter['code'].'-'.$examCenter['name'];
        }
        return $examCenterList;
    }

    public static function getSubjectDropdown($params =[])
    {
        $queryParams = [
            'selectCols' => [
                'subject.code', 
                'subject.name'
            ],
            'groupBy' => ['exam_on_demand.subject_code'],
            'joinSubject' => true,
            'orderBy' => ['subject.code' => SORT_ASC],
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $subjectList = [];
        $subjectData = self::findByParams(ArrayHelper::merge($params, $queryParams));
        if(!empty($subjectData)){
            foreach($subjectData as $subject)
            $subjectList[$subject['code']] = $subject['code'].'-'.$subject['name'];
        }
        return $subjectList;
    }

    public static function getStudentDropdown($params =[])
    {
        $queryParams = [
            'selectCols' => [
                'student.id', 
                'student.enrollment_no',
                'student.name'
            ],
            // 'groupBy' => ['exam_on_demand.subject_code'],
            'joinStudent' => true,
            'orderBy' => ['student.id' => SORT_ASC],
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $studentList = [];
        $studentData = self::findByParams(ArrayHelper::merge($params, $queryParams));
        if(!empty($studentData)){
            foreach($studentData as $student)
            $studentList[$student['id']] = $student['enrollment_no'].'-'.$student['name'];
        }
        return $studentList;
    }

    public static function saveFreeSubjects($params)
    {
        $feeParams['onDemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
        $feeParams['moduleType'] = Yii::$app->session->get(Yii::$app->student->identity->id . '-student-fee-module-type');
        $feeParams['examCenter'] = $params['examCenterCode'];
        $reAppearFee = StudentFee::calculateReAppearStudentFees($params['subjectCode'], $feeParams);
        if (empty($reAppearFee)) {
            throw new \components\exceptions\AppException('Sorry, No student re-appear fees details found.');
        }
        $totalFee = $reAppearFee['total_fee'];
        return self::_initOnDemandTransaction($reAppearFee['id'], $totalFee, StudentFee::MODULE_ONDEMAND_BOOK);
    }

    protected function _initOnDemandTransaction($studentFeeId, $amount, $module, $params = [])
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $transactionModel = new Transaction;
            $orderId = $transactionModel->createTransactionId();

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => 'Free',
                'student_fees_id' => $studentFeeId,
                'student_id' => Yii::$app->student->identity->id,
                'status' => Transaction::TYPE_STATUS_PAID,
                'amount' => 0,
                'admission_type' => Yii::$app->student->identity->admission_type
            ];

            if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC) {
                $transactionData['currency'] = Transaction::CURRENCY_INR;
               
            }
            elseif (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN) {
                if (!empty($this->postParams['inr'])) {
                    $transactionData['currency'] = Transaction::CURRENCY_INR;
                 
                }
            }


            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            if ($module === StudentFee::MODULE_ONDEMAND_BOOK) {
                $studentFeeModel = StudentFee::findById($studentFeeId, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                $ondemandData = Yii::$app->session->get(Yii::$app->student->identity->id . '-' . \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK . '-data');
                if (empty($ondemandData)) {
                    throw new AppException('Sorry, No On Demand subject data found please re-apply.');
                }
                $studentFeeModel->other_details = \yii\helpers\Json::encode($ondemandData);
                $studentFeeModel->save(true, ['other_details']);
            }
            // Requested Data dump on transaction details Table
            $detailParams = [
                'transaction_id' => $transactionId,
                //'request_data' => \yii\helpers\Json::encode($requestedParams)
            ];
            (new \common\models\TransactionDetail)->createTransactionDetails($detailParams);

            // clear session information
            if (\Yii::$app->session->has('_payment')) {
                \Yii::$app->session->remove('_payment');
            }
          // \Yii::$app->session->set('_payment', $data);
           
            $odeData = \yii\helpers\Json::decode($studentFeeModel->other_details);
            if (!empty($odeData)) {
                // add record in examOnDemand
                \common\models\ExamOnDemand::addReappearRecord(Yii::$app->student->identity->id, $odeData);
            }
            $transaction->commit();

            return [
                'status' => 1,
                'type' => self::TYPE_CONFIRMED,
                'message' => 'subject saved !!'
            ];
        }
        catch (\Exception $ex) {
            $transaction->rollBack();

            return [
                'status' => 0,
                'message' => 'Invalid Exception!!'
            ];
        }
    }

}
