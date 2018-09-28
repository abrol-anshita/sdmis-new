<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ActionLog;
/**
 * Description of ActionLogSearch
 *
 * @author Nitish Mallick
 */
class ActionLogSearch extends ActionLog
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['device_type', 'ip_address', 'browser_name', 'created_on'], 'string'],
            [['student_id', 'application_status', 'user_by'], 'integer'],
        ];
    }    
    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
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
        $query = ActionLog::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'student_id' => $this->student_id,
            'application_status' => $this->application_status,
            'user_by' => $this->user_by,
            'device_type' => $this->device_type,
            'browser_name' => $this->browser_name
        ]);
        $query->andFilterWhere(['like', 'action_log.ip_address', $this->ip_address]);
        $query->andFilterWhere(['like', 'action_log.created_on', $this->created_on]);

        return $dataProvider;
    }
}
