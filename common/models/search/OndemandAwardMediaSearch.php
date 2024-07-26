<?php


namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\OndemandAwardMedia;

/**
 * Description of OndemandAwardMediaSearch
 *
 * @author HP
 */
class OndemandAwardMediaSearch extends Model
{
    public $filename;
    
    public function rules()
    {
        return [
            [['filename'], 'string'],
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['filename']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'filename' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'filename' => 'cleanEncodeUTF8'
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
        $query = OndemandAwardMedia::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
        ]);
        
        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere(['like', 'ondemand_award_media.filename' , $this->filename]);
        $query->orderBy(['id' => SORT_DESC]);        
        return $dataProvider;
    }
}
