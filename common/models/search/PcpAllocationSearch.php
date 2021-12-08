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

    private $academic_year_code;
    private $block_code;
    private $regional_center_code;

    public function rules()
    {
        return [
            [[ 'academic_year_code', 'block_code'], 'integer'],
            [[ 'regional_center_code'], 'integer'],
        ];
    }

    public function search($params, $report = false)
    {
        if(empty($this->academic_year_code)){
            $this->academic_year_code = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        }

        if(empty($this->block_code)){
            $this->block_code = Block::getActiveBlock(Stream::STREAM_1CODE);
        }


        $query = StudyCenter::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => []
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
            FROM pcp_study_centre_allocation
            GROUP BY academic_year_code, block_code, study_centre_id) pcp_centre', 'pcp_centre.study_centre_id = study_center.id');
        $query->groupBy(['study_center.id']);
        $query->orderBy([
            'study_center.regional_center_code' => SORT_ASC
        ]);


        if($report){
            return $query->asArray()->all();
        }
        return $dataProvider;

    }

}