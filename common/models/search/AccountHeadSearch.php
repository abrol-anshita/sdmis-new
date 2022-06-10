<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\AccountHead;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AccountHeadSearch
 *
 * @author HP
 */
class AccountHeadSearch extends AccountHead {
    public function rules()
    {
        return [
            [['code', 'parent_code'], 'integer'],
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
        $query = AccountHead::find()
                ->where('account_head.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code,
            'title' => $this->title,
            'parent_code' => $this->parent_code
        ]);
       // $query->andFilterWhere(['like', 'academic_year.name', $this->name]);

        return $dataProvider;
    }
}
