<?php

namespace common\models;

use Yii;
use common\models\caching\ModelCache;
use common\models\base\StudentSubjectRecheck as BaseStudentSubjectRecheck;

/**
 * Description of StudentSubjectRecheck
 *
 * @author Anshita
 */
class StudentSubjectRecheck extends BaseStudentSubjectRecheck
{

    const EXAM_TYPE_ONDEMAND = 1;
    const EXAM_TYPE_PUBLIC = 2;
    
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                   
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['comment','exam_year','exam_block','subject_code','exam_type','recheck_type','exam_date','applied_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'comment' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_block' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'recheck_type' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'applied_date' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'comment' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_block' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'recheck_type' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'applied_date' => 'cleanEncodeUTF8',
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

        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_subject_recheck.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
        }

        if (isset($params['recheckType'])) {
            $modelAQ->andWhere($tableName . '.recheck_type =:recheckType', [':recheckType' => $params['recheckType']]);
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

    public static function findByRecheckType($recheckType, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['recheckType' => $recheckType], $params));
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

    public static function saveOnDemandData($submittedSubjects, $studentId, $params = [])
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
        
        $exam_block = substr($params['accountSubHead'],2,3);
        $exam_year = $params['examYear'];
        foreach ($submittedSubjects as $subjectCode => $type) {
            $model = new StudentSubjectRecheck;
            $model->student_id = $studentId;
            $model->exam_year = $exam_year;
            $model->exam_block = $exam_block;
            $model->subject_code = $subjectCode;
            $model->exam_type = self::EXAM_TYPE_ONDEMAND;
            $model->recheck_type = $type;
            $model->applied_date = $params['appliedDate'];
            $model->exam_date = ExamOnDemand::getExamDate($studentId, [
                                    'subjectCode' => $subjectCode,
                                    'examYear' => $params['examYear'],
                                    'accountSubHead' => $params['accountSubHead']
                                ]);
            $model->student_fee_id = !empty($params['feeId']) ? $params['feeId'] : NULL;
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

         $exam_block = substr($params['accountSubHead'],2,3);
         $exam_year = $params['examYear'];
            
        foreach ($submittedSubjects as $subjectCode => $type) {
           
            $model = new StudentSubjectRecheck;
            $model->student_id = $studentId;
            $model->exam_year = $exam_year;
            $model->exam_block = $exam_block;
            $model->subject_code = $subjectCode;
            $model->exam_type = self::EXAM_TYPE_PUBLIC;
            $model->recheck_type = $type;
            $model->applied_date = $params['appliedDate'];
            $datesheet  = PublicExamDatesheet::findByKeys( [
                'subjectCode' => $subjectCode,
                'examYear' => $exam_year,
                'examBlock' => $exam_block,
                'isOverseas' => $studentModel->admission_type
            ]);
            if(!empty($datesheet)){
                $model->exam_date = $datesheet['theory_exam_date'];
            }

            $model->student_fee_id = !empty($params['feeId']) ? $params['feeId'] : NULL;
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
    
    public static function getPublicExamBlocks(){
        return[
            '104' => '1 - April',
            '110' => '2 - October'
        ];
    }
    
    public static function getOnDemandBlocks(){
        return[
            '101' => 'A - Jan',
            '102' => 'A - Feb',
            '103' => 'A - Mar',
            '106' => 'A - Jun',
            '107' => 'A - Jul',
            '108' => 'A - Aug',
            '109' => 'A - Sep',
            '112' => 'A - Dec',
            '201' => 'B - Jan',
            '202' => 'B - Feb',
            '203' => 'B - Mar',
            '206' => 'B - Jun',
            '207' => 'B - Jul',
            '208' => 'B - Aug',
            '209' => 'B - Sep',
            '212' => 'B - Dec',
           
        ];
    }

}
