<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\DashboardNotification;

/**
 * DashboardNotificationSearch represents the model behind the search form of `common\models\DashboardNotification`.
 */
class DashboardNotificationSearch extends DashboardNotification
{
    /**
     * @inheritdoc
     */
    
    public $studentLogin = false;

    public function rules()
    {
        return [
            [['created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['title', 'start_date', 'end_date'], 'string'],
            [['is_active'], 'safe'],
        ];
    }

    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['title','start_date','end_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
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
        $query = DashboardNotification::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        if ($this->studentLogin) {
            $studentModel = Yii::$app->student->identity;
            $query->innerJoin('dashboard_notification_detail', 'dashboard_notification_detail.notification_id = dashboard_notification.id');
            $query->andFilterWhere([
                'dashboard_notification.type' => DashboardNotification::TYPE_STUDENT,
                'dashboard_notification_detail.academic_year_code' => $studentModel->academic_year_code,
                'dashboard_notification_detail.stream_code' => $studentModel->stream_code,
                'dashboard_notification_detail.block_code' => $studentModel->block_code,
                'dashboard_notification_detail.course_code' => $studentModel->course_code,
                'dashboard_notification_detail.application_status' => $studentModel->application_status,
                'dashboard_notification_detail.pay_status' => $studentModel->pay_status,
            ]);
            $query->andFilterWhere(['<=', 'start_date', date('Y-m-d')]);
            $query->andFilterWhere(['>=', 'end_date', date('Y-m-d')]);
        } elseif (Yii::$app->user->identity->role_id == \common\models\Role::ROLE_REGIONALCENTER) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->identity->id);
            if ($userConnection && isset($userConnection['regional_code']) && !empty($userConnection['regional_code'])) {
                $query->leftJoin('dashboard_notification_detail', 'dashboard_notification_detail.notification_id = dashboard_notification.id and dashboard_notification_detail.reference_type=' . DashboardNotification::TYPE_REGIONAL);
                $query->andWhere(['or', ['dashboard_notification_detail.reference_id' => [0, $userConnection['regional_code']]], ['dashboard_notification.created_by' => Yii::$app->user->id]]);
            }
        } elseif (Yii::$app->user->identity->role_id == \common\models\Role::ROLE_STUDYCENTER) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->identity->id);
            if ($userConnection && isset($userConnection['study_center_id']) && !empty($userConnection['study_center_id'])) {
                $query->innerJoin('dashboard_notification_detail', 'dashboard_notification_detail.notification_id = dashboard_notification.id');
                $query->andFilterWhere([
                    'in',
                    'dashboard_notification_detail.reference_type', [DashboardNotification::TYPE_AI, DashboardNotification::TYPE_AVI, DashboardNotification::TYPE_AA]
                ]);
                $query->andWhere(['or', ['dashboard_notification_detail.reference_id' => [0, $userConnection['study_center_id']]], ['dashboard_notification.created_by' => Yii::$app->user->id]]);
            }            
        }

        if (!empty($this->start_date)) {
            $query->andFilterWhere(['>=', 'start_date', $this->start_date]);
        }

        if (!empty($this->end_date)) {
            $query->andFilterWhere(['>=', 'end_date', $this->end_date]);
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'created_on' => $this->created_on,
            'created_by' => $this->created_by,
            'modified_on' => $this->modified_on,
            'modified_by' => $this->modified_by,
        ]);

        $query->andFilterWhere(['like', 'is_active', $this->is_active]);

        return $dataProvider;
    }
}
