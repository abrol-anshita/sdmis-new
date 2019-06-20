<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\PublicExamCenter;
/**
 * Description of PublicExamCenterSearch
 *
 * @author Amit Handa
 */
class PublicExamCenterSearch extends PublicExamCenter
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['code', 'public_exam_center_code', 'regional_code'], 'integer']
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
        $query = PublicExamCenter::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if ( Yii::$app->user->hasAllRcExaminationRole()) {
            $query->andWhere('regional_code IS NOT NULL');
        }
        
        $query->andFilterWhere([
            'regional_code' => $this->regional_code,
            'code' => $this->code
        ]);

        return $dataProvider;
    }
}
