<?php 

namespace common\models\report;

use common\models\ExamCenter;
use common\models\ExamOnDemand;
use common\models\Regional;
use common\models\UserConnection;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;

class OdeReport extends Model
{
    public $regional_code;
    public $exam_date;
    public $to_date;
    public $exam_center_code;
    public $subject_code;
    public $course_code;
    const PRESENT = 'present';
    const ABSENT = 'absent';
    const UNFAIR = 'unfair';

    public function rules()
    {
        return [
            [['regional_code', 'exam_center_code', 'subject_code','course_code'], 'integer'],
            [[ 'exam_date', 'to_date'], 'string']
        ];
    }

    public function searchOdeAttendance($params)
    {
        $this->load($params);

        if(empty($this->exam_date)){
            return false;
        }
        if(Yii::$app->user->hasExamCenterRole()){
            $userConnection = UserConnection::findByUserId(Yii::$app->user->id, ['notNullExamCenterCode']);
            if(!empty($userConnection)){
                $examCenterCode = $userConnection['exam_center_code'];
                $examCenterRegionalCode = ExamCenter::findByRegionalCode($examCenterCode);
                $this->exam_center_code = $examCenterCode;
                $this->regional_code = $examCenterRegionalCode;
            }
        }
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query = ExamOnDemand::find();
        $selectCols = [
                    new \yii\db\Expression("COUNT( CASE WHEN attendance = '".self::PRESENT."' THEN exam_on_demand.id END ) AS present"),
                    new \yii\db\Expression("COUNT( CASE WHEN attendance = '".self::ABSENT."' THEN exam_on_demand.id END ) AS absent"),
                    new \yii\db\Expression("COUNT( CASE WHEN attendance = '".self::UNFAIR."' THEN exam_on_demand.id END ) AS unfair"),
                    new \yii\db\Expression("COUNT( exam_on_demand.id) AS total"),
            ];

        
        if(!empty($this->regional_code) && empty($this->exam_center_code)){
            $queryParams = [
                'exam_center.code AS examCenterCode',
                    new \yii\db\Expression("CONCAT(exam_center.code,'-',exam_center.name) AS examCenter")
                ];
            $groupBy = ['exam_center.code' , new \yii\db\Expression("CONCAT(exam_center.code,'-',exam_center.name)") ];
            $query->innerJoin('exam_center', 'exam_center.code = exam_on_demand.`exam_center_code`');
            $orderBY = ['exam_center.code' =>SORT_ASC];
            $query->andWhere('exam_center.regional_code = :regionalCode', [':regionalCode' => $this->regional_code]);
        }elseif(!empty($this->exam_center_code) && empty($this->subject_code)){
            if(empty($this->regional_code)){
                $this->exam_center_code = '';
                return $this->searchOdeAttendance($p = []);
            }
            $regionalCode = ExamCenter::findByRegionalCode($this->exam_center_code);
            if($this->regional_code != $regionalCode){
                $this->exam_center_code = '';
                $this->subject_code = '';
                foreach ($params as $key => $value) {
                    if(!empty($value)) {
                        $att = $this->attributes;
                        foreach($att as $keyVal => $val){
                            $params[$key][$keyVal] = $val;
                        }
                    }
                }
                return $this->searchOdeAttendance($params);
            }
            $queryParams = [
                'subject.code AS subjectCode',
                new \yii\db\Expression("CONCAT(subject.code,'-',subject.name) AS subject")
            ];
            $groupBy = ['subject.code' , new \yii\db\Expression("CONCAT(subject.code,'-',subject.name)") ];
            $query->innerJoin('subject', 'subject.code = exam_on_demand.`subject_code`');
            $orderBY = ['subject.code' =>SORT_ASC];
            $query->andWhere('exam_on_demand.exam_center_code = :examCenterCode', [':examCenterCode' => $this->exam_center_code]);
        }elseif(!empty($this->subject_code)){
            if(empty($this->regional_code)){
                $this->exam_center_code = '';
                return $this->searchOdeAttendance($p = []);
            }
            $regionalCode = ExamCenter::findByRegionalCode($this->exam_center_code);
            if($this->regional_code != $regionalCode){
                $this->exam_center_code = '';
                $this->subject_code = '';
                foreach ($params as $key => $value) {
                    if(!empty($value)) {
                        $att = $this->attributes;
                        foreach($att as $keyVal => $val){
                            $params[$key][$keyVal] = $val;
                        }
                    }
                }
                return $this->searchOdeAttendance($params);
            }
            if(empty($this->exam_center_code)){
                $this->subject_code = '';
                return $this->searchOdeAttendance($p = []);
            }
            return $this->searchOdeAttendanceStudent($this->exam_center_code, $this->exam_date, $this->subject_code);
        }else{
            $queryParams = ['exam_center.`regional_code` AS regionalCode' , 
                            new \yii\db\Expression("CONCAT(regional.code,'-',regional.name) AS regional")
                        ];    
            $query->innerJoin('exam_center', 'exam_center.code = exam_on_demand.`exam_center_code`');
            $query->innerJoin('regional', 'regional.code = exam_center.`regional_code`');
            $groupBy = ['exam_center.`regional_code`'];
            $orderBY = ['regional.code' =>SORT_ASC];
        
        }
        $selectCols = ArrayHelper::merge($queryParams, $selectCols);
        
            $query->select($selectCols)
                ->andWhere('exam_on_demand.confirm_date = :confirmDate', [':confirmDate' => date("Y-m-d", strtotime($this->exam_date))])
                ->groupBy($groupBy)
                ->orderBy($orderBY);

        
        

        // echo $query->createCommand()->getRawSql(); die;

        return $query->asArray()->all();
    }

    public function searchOdeAttendanceStudent($exam_center_code, $exam_date, $subject_code)
    {
        $query = ExamOnDemand::find()
                    ->select(['student.name', 'student.enrollment_no', 
                            new \yii\db\Expression("CASE WHEN exam_on_demand.attendance = '".self::PRESENT."' THEN exam_on_demand.attendance END  AS present"),
                            new \yii\db\Expression(" CASE WHEN exam_on_demand.attendance = '".self::ABSENT."' THEN exam_on_demand.attendance END  AS absent"),
                            new \yii\db\Expression("CASE WHEN exam_on_demand.attendance = '".self::UNFAIR."' THEN exam_on_demand.attendance END  AS unfair"),
                            new \yii\db\Expression("COUNT( exam_on_demand.id) AS total"),
                            ])
                    ->innerJoin('student', 'student.id = exam_on_demand.student_id')
                    ->andWhere('exam_on_demand.confirm_date = :confirmDate', [':confirmDate' => date("Y-m-d", strtotime($this->exam_date))])
                    ->andWhere('exam_on_demand.exam_center_code = :examCenterCode', [':examCenterCode' => $this->exam_center_code])
                    ->andWhere('exam_on_demand.subject_code = :subjectCode', [':subjectCode' => $this->subject_code])
                    ->groupBy(['exam_on_demand.student_id']);

        return $query->asArray()->all(); 


    }


}