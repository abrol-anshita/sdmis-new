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
    public $pay_status;
    public $application_status;
    public $code;
    public $name;

    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_code', 'code' ,'state_code', 'district_code', 'pay_status', 'application_status'], 'integer'],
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
                ->innerJoin('center_registration_activity', 'center_registration.id = center_registration_activity.center_registration_id')
                ->where('center_registration.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'name', 'code','is_active', 'seats_available', 
                    'pay_status', 'state_code', 'district_code', 'application_status', 'created_on',
                    'created_on' => [
                        'asc' => ['center_registration.created_on' => SORT_ASC],
                        'desc' => ['center_registration.created_on' => SORT_DESC],
                    ], 
                ]]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'regional_center_code' => $this->regional_code,
            'state_code' => $this->state_code,
            'district_code' => $this->district_code,
            'pay_status' => $this->pay_status
        ]);
        
        $query->andFilterWhere(['OR',
            ['LIKE', 'center_registration.name', $this->name],
            ['LIKE', 'center_registration.address1', $this->name],
            ['LIKE', 'center_registration.address2', $this->name],
            ['LIKE', 'center_registration.code', $this->name]
        ]);
        
        if (isset($params['sort'])) {
            if ($params['sort'] == 'application_status') {
                $query->orderBy(['center_registration_activity.application_status' => SORT_ASC]);
            }
            else if ($params['sort'] == '-application_status') {
                $query->orderBy(['center_registration_activity.application_status' => SORT_DESC]);
            }
        }

        return $dataProvider;
    }

}
