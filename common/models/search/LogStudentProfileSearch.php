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
    public $search;
    public $medium_code;
    public $status;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['enrollment', 'name', 'mname', 'email', 'search'], 'string'],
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

        // grid filtering conditions
        $query->andFilterWhere([
            'ENROL_N' => $this->enrollment
        ]);

        if (!empty($this->name)) {
            $query->andFilterWhere(['like', 'NAME', $this->name]);
        }

        if (!empty($this->fname)) {
            $query->andFilterWhere(['like', 'FNAME', $this->fname]);
        }

        if (!empty($this->mname)) {
            $query->andFilterWhere(['like', 'MNAME', $this->mname]);
        }

        if ($isPrint) {
            return $query->asArray()->all();
        }

        return $dataProvider;
    }
}
