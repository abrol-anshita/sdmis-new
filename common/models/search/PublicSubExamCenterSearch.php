<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\PublicSubExamCenter;
/**
 * Description of PublicSubExamCenterSearch
 *
 * @author Nitish Mallick
 */
class PublicSubExamCenterSearch extends PublicSubExamCenter
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['code', 'public_exam_center_code'], 'integer']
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
        $query = PublicSubExamCenter::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'code' => $this->code,
            'public_exam_center_code' => $this->public_exam_center_code
        ]);

        return $dataProvider;
    }
}
