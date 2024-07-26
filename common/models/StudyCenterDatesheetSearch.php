<?php

namespace common\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\StudyCenterDatesheet;
use components\exceptions\AppException;

/**
 * Description of StudyCenterDatesheetSearch
 *
 * @author Jasbeer Sinhg
 */
class StudyCenterDatesheetSearch extends StudyCenter
{
    /**
     * @inheritdoc
     */
    public $regionalCenterCode;
    public $academic_year_code;
    public $study_center_id;
    public $stream_code;
    public $block_code;
    public $search;
    
    const SHORT_FEE_PAID = 1;
    const SHORT_FEE_UNPAID = 2;

    public function rules()
    {
        return [
            [['academic_year_code', 'study_center_id','stream_code', 'block_code', 'regionalCenterCode'], 'integer'],
            [['search'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['search']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'search' => 'cleanEncodeUTF8'
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'search' => 'cleanEncodeUTF8'
                    ]
                ]
            ]
        ];
    }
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
    public function search($params =[])
    {
       
        $query = StudyCenterDatesheet::find()->innerJoin('study_center', 'study_center.id = study_center_datesheet.study_center_id');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'academic_year_code', 'stream_code','block_code', 
            ]]
        ]);

        $this->load($params);

        if (Yii::$app->user->hasRegionalCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (empty($userConnectionModel) || empty($userConnectionModel['regional_code'])) {
                throw new AppException('Not a valid user');
            }
            $this->regionalCenterCode = $userConnectionModel['regional_code'];
        }
        
        if (!empty($this->regionalCenterCode)) {
            $query->andWhere('study_center.regional_center_code =:regionalCenterCode', [':regionalCenterCode' => $this->regionalCenterCode]);
        }
        
        $query->andFilterWhere([
            'study_center_datesheet.study_center_id' => $this->study_center_id,
            'study_center_datesheet.academic_year_code' => $this->academic_year_code,
            'study_center_datesheet.stream_code' => $this->state_code,
            'study_center_datesheet.block_code' => $this->district_code,
        ]);
        
        return $dataProvider;
    }

}
