<?php

namespace common\models\search;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OndemandAward;
/**
 * Description of OndemandAwardSearch
 *
 * @author HP
 */
class OndemandAwardSearch extends Model
{
    public $academic_year_code;
    public $block_code;
    public $regional_code;
    public $subject_code;
    public $exam_date;
    public $sheet_serial_no;
    public $fictitious_rollno;
    public $created_on;
    public $course_code;
    public $marks_type;
    public $ifMarks = false;


    public function rules()
    {
        return[
            [['exam_date', 'marks_type'], 'string'],
            [['academic_year_code','block_code', 'regional_code', 'course_code', 'subject_code', 'sheet_serial_no', 'fictitious_rollno'],'integer'],
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['fictitious_rollno','exam_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'fictitious_rollno' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'fictitious_rollno' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
        ];
    }
    
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
    
    public function search($params = [], $print = false)
    {
        $query = OndemandAward::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'ondemand_award.academic_year_code'=> $this->academic_year_code,
            'ondemand_award.block_code'=> $this->block_code,
            'ondemand_award.regional_code'=> $this->regional_code,
            'ondemand_award.subject_code'=> $this->subject_code,
            'ondemand_award.sheet_serial_no'=> $this->sheet_serial_no,
            'ondemand_award.fictitious_rollno'=> $this->fictitious_rollno,
        ]);
        
        if(!empty($this->exam_date)){
            $query->andFilterWhere([            
                'ondemand_award.exam_date'=> date('Y-m-d', strtotime($this->exam_date)),
            ]);
        }
        
        $query->orderBy([
            'subject_code' => SORT_ASC,
            'sheet_serial_no' => SORT_ASC,
            'fictitious_rollno' => SORT_ASC
        ]);
        
        if($print){
            return $query->asArray()->all();
        }
        
        return $dataProvider;
    }
    
    public function buildPrintData($data)
    {
       $records = [];
       if(empty($data)){
           return $records;
       }
       
       foreach ($data as $key => $value) {
           $records[$value['regional_code']][$value['subject_code']][$value['sheet_serial_no']][] = ['roll_no' => $value['fictitious_rollno'], 'marks' => $value['marks']];
       }
       
       return $records;
    }
    
}
