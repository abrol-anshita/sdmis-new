<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OtpLogs;
/**
 * Description of OtpLogSearch
 *
 * @author HP
 */
class OtpLogSearch extends OtpLogs
{
    public $sent_to;
    
    public function rules()
    {
        return [
            [['sent_to'], 'string']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['sent_to']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'sent_to' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'sent_to' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
        ];
    }
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }
    
    public function search($params)
    {
        $query = OtpLogs::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'created_on'
                ],
            ],
        ]);
        $query->orderBy(['id' => SORT_DESC]);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $this->load($params);
        if(isset($this->sent_to) && !empty($this->sent_to)){
            $query->andWhere('otp_logs.sent_to = :sentTo', [':sentTo' => $this->sent_to]);
        }
        
        return $dataProvider;
        
    }
}
