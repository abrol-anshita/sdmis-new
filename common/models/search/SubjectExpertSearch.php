<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\SubjectExpert;

/**
 * Description of SubjectExpertSearch
 *
 * @author Jasbeer Singh
 */
class SubjectExpertSearch extends SubjectExpert
{
    public $search;
    public $email;
    public $role_id;
    public $status;
    public $regionalCenterCode;
    public $studyCenterId;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function rules()
    {
        return [
            [['search', 'email'], 'string'],
            [['role_id', 'status'], 'integer'],
        ];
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
        $query = SubjectExpert::find()
                ->innerJoin('user', 'user.id = subject_expert.user_id')
                ->innerJoin('role', 'role.id = user.role_id')
                // ->select(['user.*'])
                ->where('user.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        
        if ($this->regionalCenterCode) {
            $query->andWhere('subject_expert.regional_code = :regionalCenterCode', [':regionalCenterCode' => $this->regionalCenterCode]);
        }

        if ($this->studyCenterId) {
            $query->andWhere('subject_expert.study_center_id = :studyCenterId', [':studyCenterId' => $this->studyCenterId]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
             'sort' => [
                'attributes' => [
                    'email', 'firstname','username', 'role','status',
                    'role_id' => [
                        'asc' => ['role.name' => SORT_ASC],
                        'desc' => ['role.name' => SORT_DESC],
                    ], 
            ]]
        ]);

        $this->load($params);
        $query->andFilterWhere([
            'user.status' => $this->status,
            'role_id' => $this->role_id,
            'email' => $this->email
        ]);

        $query->andFilterWhere(['or',
            ['like', 'user.firstname', $this->search],
            ['like', 'user.lastname', $this->search],
            ['like', 'user.username', $this->search]
        ]);

        return $dataProvider;
    }

}
