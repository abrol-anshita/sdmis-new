<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\CourseGroupSubject;
/**
 * Description of CourseGroupSubjectSearch
 *
 * @author Azam
 */
class CourseGroupSubjectSearch extends CourseGroupSubject
{
    public $course_group_id;
    public $course_id;
    public $subject_code;
    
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
        $baseRules = parent::rules();
        $myRules = [
            [['course_group_id', 'course_id', 'subject_code'], 'integer'],
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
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
        $query = CourseGroupSubject::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $query->orderBy(['course_group_subject.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
