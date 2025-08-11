<?php

namespace common\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\base\ExamOnDemandPractical as BaseExamOnDemandPractical;
use common\models\caching\ModelCache;

class ExamOnDemandPractical extends BaseExamOnDemandPractical
{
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
                'attributes' => ['attendance_type']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'attendance_type' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'attendance_type' => 'cleanEncodeUTF8',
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

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['examOnDemandId'])) {
            $modelAQ->andWhere($tableName . '.exam_on_demand_id =:examOnDemandId', [':examOnDemandId' => $params['examOnDemandId']]);
        }
        
        if (isset($params['attendanceType'])) {
            $modelAQ->andWhere($tableName . '.attendance_type =:attendanceType', [':attendanceType' => $params['attendanceType']]);
        }
        
        if (isset($params['marksNotZero'])) {
            $modelAQ->andWhere($tableName . '.practical_marks > 0 ');
        }
      
        if (isset($params['joinExamOnDemand'])) {
            $modelAQ->innerJoin('exam_on_demand', 'exam_on_demand.id = exam_on_demand_practical.exam_on_demand_id');
            
            if (isset($params['examStudentId'])) {
                $modelAQ->andWhere('exam_on_demand.student_id =:examStudentId', [':examStudentId' => $params['examStudentId']]);
            }
            if (isset($params['examYear'])) {
                $modelAQ->andWhere('exam_on_demand.academic_year_code =:examYear', [':examYear' => $params['examYear']]);
            }
            
            if (isset($params['examBlock'])) {
                $modelAQ->andWhere('exam_on_demand.block_code =:examBlock', [':examBlock' => $params['examBlock']]);
            }
            
            if (isset($params['joinStudent'])) {
                $modelAQ->innerJoin('student', 'student.id = exam_on_demand.student_id');
                if (isset($params['courseCode'])) {
                    $modelAQ->andWhere('student.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
                }
                
                if (isset($params['gender'])) {
                    $modelAQ->andWhere('student.gender =:gender', [':gender' => $params['gender']]);
                }
                
                if (isset($params['examCenterCode'])) {
                    $modelAQ->andWhere('exam_on_demand.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
                }
                
                if (isset($params['regionalCenterCode'])) {
                    $modelAQ->andWhere('student.regional_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
                }
                
                if (isset($params['joinExamCenter'])) {
                    $modelAQ->innerJoin('exam_center', 'exam_center.code = exam_on_demand.exam_center_code');
                    if (isset($params['regionalCenterCode'])) {
                        $modelAQ->andWhere('exam_center.regional_code =:regionalCenterCode', [':regionalCenterCode' => $params['regionalCenterCode']]);
                    }
                }            
                
            }
            if (isset($params['joinSubject'])) {
                $modelAQ->innerJoin('subject', 'subject.code = exam_on_demand.subject_code');
                if (isset($params['isPractical'])) {
                    $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
                }
            } 
        }
        // echo $modelAQ->createCommand()->getRawSql();die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByExamOnDemandId($examOnDemandId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examOnDemandId' => $examOnDemandId], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }

    public static function getSummativeStudentList($subjectCode,$params = [])
    {
        $confirmStartDateBefore15Days = date('Y-m-d', strtotime('-15 days'));
        $yesterday = date('Y-m-d', strtotime('-1 days'));
        if (!isset($params['confirmFromDate']) || empty($params['confirmFromDate'])) {
            $params['confirmFromDate'] = $confirmStartDateBefore15Days;
        }

        if (!isset($params['confirmToDate']) || empty($params['confirmToDate'])) {
            $params['confirmToDate'] = $yesterday;
        }

        $columns = 'exam_on_demand.id as exam_on_demand_id,exam_on_demand.subject_code,'.
                    'subject.name as subject_name,subject.practical_max_marks,student.enrollment_no, student.name, student.reference_no, student.stream_code,student.course_code,'.
                    'exam_on_demand.exam_center_code,student.regional_code,exam_on_demand.academic_year_code as exam_year,exam_on_demand.block_code as exam_block,regional.name as regional_name , exam_on_demand.confirm_date';
        //Student list filtered by subject
        $queryParams = [
           'selectCols' => $columns,
           'joinStudent' => TRUE,
           'joinSubject' => TRUE,
           'joinExamCenter' => TRUE,
        //    'studyCentreCategory' => 1,
           'joinRegionalCenter' => TRUE,
           'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
           'orderBy' => ['student.enrollment_no' => SORT_ASC],
           'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        //    'confirmFromDate' => $confirmStartDateBefore15Days,
        //    'confirmToDate' => $yesterday
        ];
        $students = \common\models\ExamOnDemand::findBySubjectCode($subjectCode, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        return $students;
    }

    public static function addSummativeData($students,$params = [])
    {
        $summativeData = [];
        if($students != NULL){
            $summativeData['headerData']['exam_year'] = $students[0]['exam_year'];
            $summativeData['headerData']['exam_block'] = (\common\models\Block::getStreamReferenceCode($students[0]['exam_block'])) == 'A' ? 'April' : 'October' ;
            $summativeData['headerData']['regional_name'] = $students[0]['regional_name'];
            $summativeData['headerData']['subject_name'] = $students[0]['subject_code'].'-'.$students[0]['subject_name'];
            $summativeData['headerData']['study_centre_code'] = $students[0]['exam_center_code'];
            $summativeData['headerData']['stream1_max_marks'] = isset($students[0]['summative_max_marks']) ? $students[0]['summative_max_marks'] : '50';
            // $summativeData['headerData']['stream2_max_marks'] = $students[0]['summative_max_marks'] + $students[0]['formative_max_marks'];
        //    echo "<pre>"; print_r($students); die;
        // echo "<pre>";
            //Inserting student data for summative assessment
            foreach ($students as $key => $data) {
                //  print_r($data); 
                $studentSummative = self::findByExamOnDemandId($data['exam_on_demand_id'],ArrayHelper::merge($params, ['joinExamOnDemand' => true]));
                // print_r($studentSummative); 
                if(empty($studentSummative)){
                    $summativeModel = new ExamOnDemandPractical;
                    $summativeModel->exam_on_demand_id = $data['exam_on_demand_id'];
                    if($summativeModel->validate() && $summativeModel->save()){
                        $arr = \yii\helpers\ArrayHelper::merge($data,$summativeModel->attributes);
                        $summativeData['recordData'][$key] = $arr;

                    }
                }else{
                    $arr = \yii\helpers\ArrayHelper::merge($data,$studentSummative);
                    $summativeData['recordData'][$key] = $arr;
                }
                
            }
        }
        return $summativeData;
    }
}