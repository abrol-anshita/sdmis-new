<?php

namespace common\models;

use Yii;
use common\models\base\StudentExamOndemand as BaseStudentExamOndemand;

/**
 * Description of StudentExamOndemand
 *
 * @author Nitish
 */
class StudentExamOndemand extends BaseStudentExamOndemand
{
    public static function primaryKey()
    {
        return ['exam_center_code', 'student_id', 'subject_code', 'proposed_date'];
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
                'attributes' => ['academic_year_code', 'block_code', 'exam_center_code', 'student_id', 'subject_code','proposed_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'proposed_date' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_center_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'proposed_date' => 'cleanEncodeUTF8',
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
        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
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

        if (isset($params['joinSubject'])) {
            $modelAQ->innerJoin('subject', 'subject.code = student_exam_ondemand.subject_code');

            if (isset($params['joinCourse'])) {
                $modelAQ->innerJoin('course', 'course.code = subject.course_code');
            }

            if (isset($params['subjectIsPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['subjectIsPractical']]);
            }
        }

        if (isset($params['joinExaminationPaper'])) {
            $modelAQ->innerJoin('examination_paper', 'examination_paper.subject_code = student_exam_ondemand.subject_code');
        }

        if (isset($params['joinExamCenter'])) {
            $modelAQ->innerJoin('exam_center', 'exam_center.code = student_exam_ondemand.exam_center_code');
        }

        if (isset($params['isStudentFirstExamBelongTheseDates'])) {
            $subModelAQ = ExamOnDemand::find()
                    ->select(['student_id'])
                    ->where('confirm_date < :confirmDate', [':confirmDate' => $params['isStudentFirstExamBelongTheseDates']])
                    ->andWhere('confirm_date IS NOT NULL');

            $modelAQ->andWhere(['NOT IN', 'student_exam_ondemand.student_id', $subModelAQ]);
        }

        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = student_exam_ondemand.student_id');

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
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_exam_ondemand`.* FROM `student_exam_ondemand`'){
            throw new \components\exceptions\AppException('Student Exam Ondemand Model parameter empty case.');
        }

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
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function getSelectedCenters($studentId, $params = [])
    {
        $data = self::find()
                ->select('student_exam_ondemand.*, subject.name as subjectName, exam_center.name, exam_center.address, exam_center.address1, exam_center.address2')
                ->leftJoin('exam_center', 'student_exam_ondemand.exam_center_code = exam_center.code')
                ->leftJoin('subject', 'student_exam_ondemand.subject_code = subject.code')
                ->where('student_exam_ondemand.student_id=:studentId', [':studentId' => $studentId])
                ->andWhere('subject.on_demand=:onDemand', [':onDemand' => Subject::IS_ON_DEMAND_YES])
                ->orderBy(['student_exam_ondemand.proposed_date' => SORT_ASC])
                ->asArray()
                ->all();
        if (!empty($data)) {
            return $data;
        }
        return [];
    }
    
    public static function getStudentExamDates($centerCode)
    {
        $data = self::find()
                ->select('student_exam_ondemand.*, subject.name')
                ->leftJoin('subject', 'student_exam_ondemand.subject_code = subject.code')
                ->where('student_exam_ondemand.exam_center_code=:centerCode', [':centerCode' => $centerCode])
                ->andWhere('student_exam_ondemand.student_id=:studentId', [':studentId' => Yii::$app->student->identity->id])
                ->orderBy(['student_exam_ondemand.proposed_date' => SORT_ASC])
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
            $examOnDemandExists = self::find()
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

            $model = new StudentExamOndemand;
            $model->exam_center_code = $data['examCenterCode'];
            $model->student_id = $data['studentId'];
            $model->subject_code = $data['subjectCode'];
            $model->proposed_date = $data['proposeDate'];
            $model->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
            $model->block_code = \common\models\Block::getActiveBlock($streamCode);
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return TRUE;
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
        $examSubjects = self::findByStudentId($studentId, [
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);

        if (empty($examSubjects)) {
            throw new \components\exceptions\AppException('No exam dates found !!');
        }

        $examSubjectCodes = \yii\helpers\ArrayHelper::getColumn($examSubjects, 'subject_code');
        $result = array_diff($mainSubjectCodes, $examSubjectCodes);
        
        foreach ($examSubjectCodes as $key => $examSubjectCode) {
            if(!in_array($examSubjectCode, $mainSubjectCodes)){
                throw new \components\exceptions\AppException(Subject::getName($examSubjectCode).' is not in main subject list. Please select the subject from subject selection screen!!');
            }
        }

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
                'joinExamCenterCalendarDetail' => 'innerJoin',
                'examCenterCalendarDetailSubjectCode' => $examSubject['subject_code'],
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
}
