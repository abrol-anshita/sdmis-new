<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudentEservice;

/**
 * Description of CourseSearch
 *
 * @author Azam
 */
class StudentEserviceSearch extends StudentEservice {

    public $status;
    public $delivery_mode;
    /**
     * * @inheritdoc
     */
    public function rules() {
        return [
            [['eservice_id', 'status', 'delivery_mode'], 'integer'],
            [['request_id'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios() {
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
    public function search($params) {
        $query = StudentEservice::find();
//                ->where('course.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'eservice_id' => $this->eservice_id
        ]);
        $query->andFilterWhere(['like', 'student_eservice.request_id', $this->request_id]);
        $query->andFilterWhere(['status' => $this->status]);
        $query->andFilterWhere(['delivery_mode' => $this->delivery_mode]);
        return $dataProvider;
    }

}
