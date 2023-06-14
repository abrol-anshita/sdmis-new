<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ExamCentrePractical;

class ExamCenterPracticalSearch extends ExamCentrePractical
{
    public $regional_code;
    public $state_code;
    public $district_code;
    public $code;
    public $name;

    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_code', 'code'], 'integer'],
            [['name'], 'safe'],
        ];
    }

    /*
     * @inheritdoc
     */

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ExamCentrePractical::find()
                ->innerJoin('regional', 'regional.code = exam_centre_practical.regional_code')
                ->where('exam_centre_practical.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'name', 'code','is_active', 'seats_available',
                    'regional_code' => [
                        'asc' => ['regional.name' => SORT_ASC],
                        'desc' => ['regional.name' => SORT_DESC],
                    ], 
                ]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'regional_code' => $this->regional_code,
            'state_code' => $this->state_code,
            'district_code' => $this->district_code
        ]);
        
        $query->andFilterWhere(['OR',
            ['LIKE', 'exam_centre_practical.name', $this->name],
            ['LIKE', 'exam_centre_practical.address', $this->name],
            ['LIKE', 'exam_centre_practical.address1', $this->name],
            ['LIKE', 'exam_centre_practical.address2', $this->name],
            ['LIKE', 'exam_centre_practical.code', $this->name]
        ]);

        return $dataProvider;
    }
} 
