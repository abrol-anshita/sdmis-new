<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of CenterRegistrationSearch
 *
 * @author Amit Handa
 */
class CenterRegistrationSearch extends \common\models\CenterRegistration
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
            [['regional_code', 'code' ,'state_code', 'district_code'], 'integer'],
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

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = \common\models\CenterRegistration::find()
                ->where('center_registration.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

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

        $query->andFilterWhere([
            'regional_code' => $this->regional_code,
            'state_code' => $this->state_code,
            'district_code' => $this->district_code
        ]);
        
        $query->andFilterWhere(['OR',
            ['LIKE', 'center_registration.name', $this->name],
            ['LIKE', 'center_registration.address1', $this->name],
            ['LIKE', 'center_registration.address2', $this->name],
            ['LIKE', 'center_registration.code', $this->name]
        ]);

        return $dataProvider;
    }

}
