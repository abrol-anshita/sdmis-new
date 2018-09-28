<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenterSeat;

/**
 * Description of StudyCenterSeatSearch
 *
 * @author Nitish Mallick
 */
class StudyCenterSeatSearch extends StudyCenterSeat
{
    /**
     * @inheritdoc
     */
    public $study_center_id;
    public $stream_code;
    public $block_code;
    public $seats_available;
    public $seats_consumed;
    public $preference1;
    public $preference2;
    public $preference3;
    public $academic_year_code;

    public function rules()
    {
        return [
            [['study_center_id', 'stream_code','block_code', 'seats_available', 'seats_consumed','preference1', 'preference2', 'preference3'], 'integer'],
            [['academic_year_code'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params =[])
    {
        $query = StudyCenterSeat::find();
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'study_center_id',
                    'stream_code',
                    'block_code', 
                    'seats_available',
                    'seats_consumed',
                    'preference1', 
                    'preference2', 
                    'preference3',
                    'academic_year_code'
            ]]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'study_center_id' => $this->study_center_id,
            'stream_code' => $this->stream_code,
            'block_code' => $this->block_code,
            'seats_available' => $this->seats_available,
            'seats_consumed' => $this->seats_consumed,
            'preference1' => $this->preference1,
            'preference2' => $this->preference2,
            'preference3' => $this->preference3,
            'academic_year_code' => $this->academic_year_code,
        ]);
        return $dataProvider;
    }

}
