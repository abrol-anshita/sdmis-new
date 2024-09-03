<?php

namespace common\models;

use Yii;
use common\models\caching\ModelCache;
use common\models\base\StudentRecheckSubject as BaseStudentRecheckSubject;

/**
 * Description of StudentRecheckSubject
 *
 * @author Nitish Mallick
 */
class StudentRecheckSubject extends BaseStudentRecheckSubject
{

    const TYPE_ONDEMAND_EXAM = 1;
    const TYPE_PUBLIC_EXAM = 2;
    const TYPE_RECHECK = 3;
    const TYPE_REVALUATE = 4;


    const EXPORT_RECHECK_PUBLIC_EXAM = 'export_recheck_public_exam';
    const EXPORT_RE_EVAL_PUBLIC_EXAM = 'export_re_eval_public_exam';
    const EXPORT_RECHECK_ON_DEMAND = 'export_recheck_on_demand';
    const EXPORT_RE_EVAL_ON_DEMAND = 'export_re_eval_on_demand';

    const RECHECK_REVAL_OPEN_DAYS = 15;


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
                'attributes' => ['comment','academic_year_code','block_code','subject_code','exam_type','type','exam_date','student_fees_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'comment' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'student_fees_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'comment' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'student_fees_id' => 'cleanEncodeUTF8',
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_recheck_subject.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['examType'])) {
            $modelAQ->andWhere($tableName . '.exam_type =:examType', [':examType' => $params['examType']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }

    public static function getResult($enrollmentNo, $publicExam = false, $ondemand = false)
    {
        $enrollmentNo = trim($enrollmentNo);
        $str = "?enrollmentNo={$enrollmentNo}";
        if (!empty($publicExam)) {
            $str .= "&publicExam=1";
        }
        else {
            $str .= "&publicExam=0";
        }
        if (!empty($ondemand)) {
            $str .= "&ondemand=1";
        }
        else {
            $str .= "&ondemand=0";
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://results.nios.ac.in/home/get-result" . $str,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_POSTFIELDS => "",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            return \yii\helpers\Json::decode($response);
        }
    }

    public static function saveData($submittedSubjects, $studentId, $params = [])
    {
        if (empty($submittedSubjects) || empty($studentId)) {
            return false;
        }

        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $streamCode = \common\models\Stream::STREAM_1CODE;
        if ($studentModel->course_code == \common\models\Course::SECONDARY) {
            $streamCode = \common\models\Stream::STREAM_3CODE;
        }
        else {
            $streamCode = \common\models\Stream::STREAM_4CODE;
        }
        
        $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode($streamCode);
        $blockCode = \common\models\Block::getActiveBlock($streamCode);
        if(empty($blockCode)){
            $lastActiveBlock = \common\models\Block::getLastActiveBlock($streamCode);
            if(!empty($lastActiveBlock)){
                $academicYearCode = $lastActiveBlock['academicYearCode'];
                $blockCode = $lastActiveBlock['blockCode'];
            }
        }
        
        foreach ($submittedSubjects as $subjectCode => $type) {
            $model = new StudentRecheckSubject;
            $model->student_id = $studentId;
            $model->academic_year_code = $academicYearCode;
            $model->block_code = $blockCode;
            $model->subject_code = $subjectCode;
            $model->exam_type = self::TYPE_ONDEMAND_EXAM;
            $model->type = $type;
            $model->exam_date = ExamOnDemand::getExamDate($studentId, [
                                    'subjectCode' => $subjectCode,
                                    'examYear' => $params['examYear'],
                                    'accountSubHead' => $params['accountSubHead']
                                ]);
            $model->student_fees_id = !empty($params['feeId']) ? $params['feeId'] : NULL;
            $model->save();
        }
        return true;
    }

    public static function savePublicExamData($submittedSubjects, $studentId, $params = [])
    {
        if (empty($submittedSubjects) || empty($studentId)) {
            return false;
        }

        $studentModel = Student::findById($studentId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException('No student found!!');
        }

        $blockCode = Block::getActiveBlock(Stream::STREAM_1CODE);
        $academicYearCode = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        if (empty($blockCode) || empty($academicYearCode)) {
            throw new \components\exceptions\AppException("Oops!! no active public exam block or academic year found");
        }

        foreach ($submittedSubjects as $subjectCode => $type) {
            $model = new StudentRecheckSubject;
            $model->student_id = $studentId;
            $model->academic_year_code = $academicYearCode;
            $model->block_code = $blockCode;
            $model->subject_code = $subjectCode;
            $model->exam_type = self::TYPE_PUBLIC_EXAM;
            $model->type = $type;
            $model->exam_date = StudentExamSubject::getExamDate($studentId, [
                'subjectCode' => $subjectCode,
                'examYear' => $params['examYear'],
                'accountSubHead' => $params['accountSubHead']
            ]);

             if(!empty($examDate)){
                $model->exam_date = substr($examDate['start_datetime'], 0, 10);
            }

            $model->student_fees_id = !empty($params['feeId']) ? $params['feeId'] : NULL;
            $model->save();
        }
        return true;
    }

    public static function checkResult($enrollmentNo)
    {
        $data = self::getResult($enrollmentNo);
        if (!empty($data)) {
            return true;
        }
        return false;
    }

}
