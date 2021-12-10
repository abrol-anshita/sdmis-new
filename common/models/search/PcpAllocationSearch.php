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

    public function rules()
    {
        return [
            [[ 'academic_year_code', 'block_code',  'regional_center_code', 'district', 'state'], 'integer'],
            [['name', 'code'], 'string']
        ];
    }

    public function search($params, $report = false)
    {
        if(empty($this->academic_year_code)){
            $this->academic_year_code = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        }

        if(empty($this->block_code)){
           
            $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
            $this->block_code = Block::STREAM_1BLOCK_2_CODE;
            if($activeBlock == Block::STREAM_1BLOCK_2_CODE){
                 $this->block_code = Block::STREAM_1BLOCK_1_CODE;
            }
          
        }

        $query = StudyCenter::find()->where(['category' => StudyCenter::CATEGORY_ACADEMIC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => ['state_code', 'district_code']
            ]
        ]);

        $this->load($params);
        $selectCols = [
            'study_center.*', 'pcp_centre.study_centre_id',
            'pcp_centre.sec',
            'pcp_centre.sr_sec',
        ];
        $query->select($selectCols);
        $query->leftJoin('(SELECT academic_year_code, block_code, study_centre_id, 
            MAX(CASE WHEN pcp_study_centre_allocation.course_code = 2  THEN pcp_centre_id END) sec,
            MAX(CASE WHEN pcp_study_centre_allocation.course_code = 3 THEN pcp_centre_id END) sr_sec
            FROM pcp_study_centre_allocation where  academic_year_code = '. $this->academic_year_code .' and block_code = ' . $this->block_code .'
            GROUP BY academic_year_code, block_code, study_centre_id) pcp_centre', 'pcp_centre.study_centre_id = study_center.id');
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
            $query->andFilterWhere(['district_code' => $this->district_code]);
        }

        if(!empty($this->regional_center_code)){
            $query->andFilterWhere(['regional_center_code' => $this->regional_center_code]);
        }


        if($report){
            return $query->asArray()->all();
        }
        return $dataProvider;

    }

}