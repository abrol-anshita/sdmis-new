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
        
        $query->select([
            'course_group_subject.*',
            'course_group.name as courseGroupName',
            'subject.name as subjectName'
        ]);
        $query->leftJoin('course_group', 'course_group_subject.course_group_id=course_group.id');
        $query->leftJoin('subject', 'subject.code=course_group_subject.subject_code');
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'course_group_subject.course_group_id' => $this->course_group_id,
            'course_group_subject.subject_code' => $this->subject_code
        ]);
        $query->orderBy(['course_group_subject.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
