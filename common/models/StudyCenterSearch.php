<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenter;

/**
 * Description of StudyCenterSearch
 *
 * @author Ravi Sikarwar
 */
class StudyCenterSearch extends StudyCenter
{

    /**
     * @inheritdoc
     */
    public $status;
    public $country;
    public $state;
    public $district;
    public $regionalCenter;
    public $studyMedium;
    public $gender;
    public $isArmy;
    public $physically_disabled;


    public function rules()
    {
        $baseRules = parent::rules();
        return [
            [['name', 'guid','search'], 'string'],
            [['status'], 'safe'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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
    public function search($params)
    {
        $query = StudyCenter::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

}
