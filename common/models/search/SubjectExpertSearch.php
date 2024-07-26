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
    public $application_no;
    public $mobile;
    public $subject_code;
    public $medium_code;

    public $groupBySubjectExpertId = false; // option to turn group by subject expert id on/off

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
            [['role_id', 'status','studyCenterId','regionalCenterCode','subject_code','medium_code'], 'integer'],
            [['application_no','mobile'], 'safe']
        ];
    }

    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['search','application_no','email','mobile']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'search' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'search' => 'cleanEncodeUTF8',
                        'application_no' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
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
        $query = SubjectExpert::find();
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
        
        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }
        
        $query->innerJoin('user', 'user.id = subject_expert.user_id')
                ->innerJoin('role', 'role.id = user.role_id')
                ->leftJoin('regional', 'regional.code = subject_expert.regional_code')
                ->leftJoin('study_center', 'study_center.id = subject_expert.study_center_id')
                ->leftJoin('subject_expert_detail', 'subject_expert_detail.subject_expert_id = subject_expert.id')
                ->leftJoin('subject', 'subject.code = subject_expert_detail.subject_code')
                ->leftJoin('medium', 'medium.code = subject_expert_detail.medium_code')
                // ->select(['user.*'])
                ->where('user.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        
        if (!empty($this->regionalCenterCode)) {
            $query->andWhere('subject_expert.regional_code = :regionalCenterCode', [':regionalCenterCode' => $this->regionalCenterCode]);
        }

        if (!empty($this->studyCenterId)) {
            $query->andWhere('subject_expert.study_center_id = :studyCenterId', [':studyCenterId' => $this->studyCenterId]);
        }
    
        $query->andFilterWhere([
            'subject_expert.status' => $this->status,
            'user.mobile' => $this->mobile,
            'regional.code' => $this->regionalCenterCode,
            'study_center.id' => $this->studyCenterId,
            'subject.code' => $this->subject_code,
            'medium.code' => $this->medium_code,
            'application_no' => $this->application_no,
            'user.email' => $this->email,
            
        ]);

        $query->andFilterWhere(['or',
            ['like', 'user.firstname', $this->search],
            ['like', 'user.lastname', $this->search],
            ['like', 'user.username', $this->search]
        ]);
        if($this->groupBySubjectExpertId){
            $query->groupBy('subject_expert.id');
        }
        //echo $query->createCommand()->rawSql; die;
        return $dataProvider;
    }

}
