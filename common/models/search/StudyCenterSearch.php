<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenter;
/**
 * Description of StudyCenterSearch
 *
 * @author Amit Handa
 */
class StudyCenterSearch extends StudyCenter
{   
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['code', 'course_code', 'is_practical', 'on_demand'], 'integer'],
            [['name'], 'safe'],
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
        $query = StudyCenter::find()
                ->where('study_center.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        
        if (Yii::$app->user->hasStudyCenterRole()) {
            
            if(!empty($this->nodal_center_code)) {
                $query->andFilterWhere(['study_center.nodal_center_code' => $this->nodal_center_code]);
            }
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code
        ]);
        $query->andFilterWhere(['like', 'study_center.name', $this->name]);

        return $dataProvider;
    }
}
