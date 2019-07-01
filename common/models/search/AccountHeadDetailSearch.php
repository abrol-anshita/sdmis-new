<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\AccountHeadDetail;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AccountHeadDetailSearch
 *
 * @author HP
 */
class AccountHeadDetailSearch extends AccountHeadDetail {
    
    public function rules()
    {
        return [
            [['code'], 'integer'],
            [['title'], 'safe'],
        ];
    }  
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
    public function search($params)
    {
        $query = \common\models\base\AccountHeadDetail::find()
                ->where('account_head_detail.is_delete = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'account_head_code' => $this->account_head_code
        ]);
       // $query->andFilterWhere(['like', 'academic_year.name', $this->name]);

        return $dataProvider;
    }
}
