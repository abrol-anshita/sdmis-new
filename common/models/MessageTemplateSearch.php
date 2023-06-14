<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\MessageTemplate;

/**
 * Description of MessageTemplateSearch
 *
 * @author Ravi Sikarwar
 */
class MessageTemplateSearch extends MessageTemplate
{

    public $status;
    public $type;

    public function rules()
    {
        $baseRules = parent::rules();
        return [

            [['code', 'guid', 'search'], 'string'],
            [['type'], 'safe'],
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
        $query = MessageTemplate::find()
                ->where('type =:type', ['type' => $this->type]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        if (isset($this->status) && $this->status !== '') {
            $query->andWhere('message_template.is_active=:status', [':status' => $this->status]);
        }

        $query->andWhere(['is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        $query->andFilterWhere(['like', 'title', $this->title]);

        
        return $dataProvider;
    }
    
}
