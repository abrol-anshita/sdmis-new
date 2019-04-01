<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of StudyCenterStatusActivitySearch
 *
 * @author Anshita
 */
class StudyCenterStatusActivitySearch extends \common\models\StudyCenterLog
{
    public $study_center_id;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['$study_center_id'], 'integer'],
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
        $query = \common\models\StudyCenterLog::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if(!empty($this->study_center_id)){
            $query->andWhere('study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
        }
        //echo $query->createCommand()->getRawSql();exit;
        return $dataProvider;
    }
}
