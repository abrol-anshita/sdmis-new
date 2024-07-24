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
            [['course_group_id', 'subject_code'], 'integer']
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
        $query = CourseGroupSubject::find();
        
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
            'course_group_id' => $this->course_group_id,
            'subject_code' => $this->subject_code
        ]);
        $query->orderBy(['course_group_subject.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
