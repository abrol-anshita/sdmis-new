<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Description of ExamCenterSearch
 *
 * @author Pawan Kumar
 */
class ExamCenterSearch extends \common\models\ExamCenter
{

    /** @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_code', 'code'], 'integer'],
            [['name'], 'safe'],
        ];
    }

    /*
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
        $query = \common\models\ExamCenter::find()
                ->where('exam_center.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'regional_code' => $this->regional_code,
            'code' => $this->code
        ]);
        $query->andFilterWhere(['like', 'exam_center.name', $this->name]);
        $query->orderBy(['exam_center.created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
