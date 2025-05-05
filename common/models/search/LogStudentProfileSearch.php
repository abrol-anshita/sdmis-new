<?php

namespace common\models\search;


use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\LogStudentProfile;

/**
 * Description of ExistingStudentSearch
 *
 * @author Jasbeer Singh
 */
class LogStudentProfileSearch extends LogStudentProfile
{

    public $name;
    public $mobile;
    public $email;
    public $enrollment;
    public $studyCenterId;
    public $medium_code;
    public $status;
    public $source_type;

    public $forStudentApiData = true;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['enrollment', 'name', 'email','source_type'], 'string'],
            [['studyCenterId', 'mobile', 'medium_code', 'status'], 'integer'],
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
    public function search($params, $isPrint = false)
    {
        $query = LogStudentProfile::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        if($this->forStudentApiData && empty($this->source_type)){
            return $dataProvider;
        }

        if (!empty($this->source_type)) {
            $query->andFilterWhere(['like', 'source_type', $this->source_type]);
        }

        if (!empty($this->name)) {
            $query->andFilterWhere(['like', 'student_name', $this->name]);
        }

        if (!empty($this->email)) {
            $query->andFilterWhere(['like', 'email', $this->eamil]);
        }

        if (!empty($this->mobile)) {
            $query->andFilterWhere(['like', 'mobile_no', $this->mobile]);
        }

        if (!empty($this->medium_code)) {
            $medium = \common\models\Medium::getName($this->medium_code);
            $query->andFilterWhere(['like', 'medium_of_study', $medium]);
        }

        if ($this->status != null) {
            $query->andFilterWhere(['like', 'status', $this->status]);
        }

        if ($isPrint) {
            return $query->asArray()->all();
        }

        return $dataProvider;
    }
}
