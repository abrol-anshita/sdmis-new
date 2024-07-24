<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\LabPractical;
use yii\data\ActiveDataProvider;

/**
 * Description of VideoGallerySearch
 *
 * @author Gaurvi
 */
class LabPracticalSearch extends Model
{

    public $title;
    public $status;
    public $medium_code;
    public $course_code;
    public $subject_code;
    public $is_chapter;
    public $google_recapcha_response;
    
    public function beforeValidate()
    {
        //Verify Re-Captcha only for Production Environments
        if (!\components\Helper::isDevlopmentApplication()) {
            $googleValidation = $this->validateGoogleReCaptcha($this->google_recapcha_response);
            if(!$googleValidation){
                return false;
            }
        }

        return parent::beforeValidate();
    }
    
    public function rules()
    {
        return [
            [['status', 'course_code', 'medium_code', 'is_chapter', 'subject_code'], 'integer'],
            ['title', 'string'],
            [['google_recapcha_response'], 'string']
        ];
    }
    
    public function behaviors()
    {
        return [
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['title']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'title' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'title' => 'cleanEncodeUTF8',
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
        $query = LabPractical::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        if (!$this->validate()) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'is_active' => $this->status,
            'course_code' => $this->course_code,
            'medium_code' => $this->medium_code,
            'is_chapter' => $this->is_chapter,
            'subject_code' => $this->subject_code,
            
        ]);
        
        $query->orderBy([
            'course_code' => SORT_ASC,
            'medium_code' => SORT_ASC,
            'subject_code' => SORT_ASC,
            'is_chapter' => SORT_ASC,
        ]);
        

        $query->andFilterWhere(['like', 'lab_practical.title', $this->title]);

        return $dataProvider;
    }
    
    public function getChapters()
    {
        $chapters = LabPractical::find()->select([
                    new \yii\db\Expression('DISTINCT is_chapter')
                ])->orderBy(['is_chapter' => SORT_ASC])->asArray()->all();
        $list = [];
        if (empty($chapters)) {
            return $list;
        }

        $chapters = \yii\helpers\ArrayHelper::getColumn($chapters, 'is_chapter');
        foreach ($chapters as $key => $chapter) {
            if ($chapter <= 0) {
                continue;
            }
            $list[$chapter] = "Chapter {$chapter}";
        }
        return $list;
    }
    
    public function validateGoogleReCaptcha($token)
        {
            $response =  Yii::$app->googleReCaptcha->verify($token);
            if(!$response){
                $this->addError('googleReCaptcha', 'Google Re-Captcha Verfication Failed.');
            }
            return $response;
        }
}

