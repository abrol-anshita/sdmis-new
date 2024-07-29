<?php

namespace common\models\search;

use common\models\AcademicYear;
use common\models\Block;
use Yii;
use common\models\caching\ModelCache;
use common\models\PcpStudyCentreAllocation;
use common\models\Stream;
use common\models\StudyCenter;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class PcpAllocationSearch extends Model
{

    public $academic_year_code;
    public $block_code;
    public $regional_center_code;
    public $district;
    public $state;
    public $code;
    public $name;
    public $address1;
    public $is_active;

    public function rules()
    {
        return [
            [[ 'academic_year_code', 'block_code',  'regional_center_code', 'district', 'state','is_active'], 'integer'],
            [['name', 'code'], 'string']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code', 'name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                    ]
                ]
            ]
        ];
    }
    
    public function search($params, $report = false)
    {
        if(empty($this->academic_year_code)){
            $this->academic_year_code = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        }
        
        if(empty($this->block_code)){
           
            $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
           
            
            if($activeBlock == Block::STREAM_1BLOCK_2_CODE){
                 $this->block_code = Block::STREAM_1BLOCK_1_CODE;
            }else{
                 $this->block_code = Block::STREAM_1BLOCK_2_CODE;
                 $this->academic_year_code = $this->academic_year_code -1;
            }
          
        }
       
        $query = StudyCenter::find()->where(['category' => StudyCenter::CATEGORY_ACADEMIC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => ['state_code', 'district_code', 'name','regional_centre_code', 'is_active','pincode',
                    'is_science','is_disabled','jail','total_student']
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $selectCols = [
            'study_center.id', 
            'study_center.guid', 
            'study_center.code',
            'study_center.regional_center_code',
            'study_center.state_code',
            'study_center.district_code',
            'study_center.name',
            'study_center.address1',
            'study_center.address2',
            'study_center.address3',
            'study_center.pincode',
            'study_center.is_active',
             'study_center.is_science',
            'study_center.is_disabled',
            'study_center.jail',
            'pcp_centre.study_centre_id',
            'pcp_centre.sec',
            'pcp_centre.sr_sec',
            'student.sec_student',
            'student.sr_sec_student',
            'student.total_student'
        ];
        $query->select($selectCols);
        $query->leftJoin('(SELECT academic_year_code, block_code, study_centre_id, 
            MAX(CASE WHEN pcp_study_centre_allocation.course_code = 2  THEN pcp_centre_id END) sec,
            MAX(CASE WHEN pcp_study_centre_allocation.course_code = 3 THEN pcp_centre_id END) sr_sec
            FROM pcp_study_centre_allocation where  academic_year_code = '. $this->academic_year_code .' and block_code = ' . $this->block_code .'
            GROUP BY academic_year_code, block_code, study_centre_id) pcp_centre', 'pcp_centre.study_centre_id = study_center.id');
        
        $query->leftJoin('(SELECT academic_year_code, block_code, study_center_id, 
            count(CASE
                WHEN student.course_code = 2 THEN student.id
            END) sec_student,
             count(CASE
                WHEN student.course_code = 3 THEN student.id
            END) sr_sec_student,
            count( student.id)total_student
             
            FROM student where  academic_year_code = '. $this->academic_year_code .' and block_code = ' . $this->block_code .'
            GROUP BY academic_year_code, block_code, study_center_id) student', 'student.study_center_id = study_center.id');
        
        $query->groupBy(['study_center.id']);
        $query->orderBy([
            'study_center.regional_center_code' => SORT_ASC
        ]);

        if(!empty($this->name)){
            $query->andFilterWhere(['like', 'study_center.name', $this->name]);
        }

        if(!empty($this->code)){
            $query->andFilterWhere(['code' => $this->code]);
        }

        if(!empty($this->state)){
            $query->andFilterWhere(['state_code' => $this->state]);
        }

        if(!empty($this->district)){
            $query->andFilterWhere(['district_code' => $this->district]);
        }

        if(!empty($this->regional_center_code)){
            $query->andFilterWhere(['regional_center_code' => $this->regional_center_code]);
        }
        
        if(isset($this->is_active)){
            $query->andFilterWhere(['study_center.is_active' => $this->is_active]);
        }
//        echo "<pre>";
//        print_r($dataProvider);exit;
     //echo $query->createCommand()->getRawSql(); die;
        if($report){
            return $query->asArray()->all();
        }
        return $dataProvider;

    }

}