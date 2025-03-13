<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\CourseGroup;

/**
 * Description of CourseGroupSearch
 *
 * @author Azam
 */
class CourseGroupSearch extends CourseGroup
{
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['parent_id', 'course_code'], 'integer'],
            [['name'], 'safe'],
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
        $selectCols = [
            'course_group.*',
            'course.name as courseName',
            'parent.name as parentName'

        ];
        $query = CourseGroup::find()
            ->select($selectCols)
            ->where('course_group.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);


        $query->leftJoin('course_group parent', 'parent.id=course_group.parent_id');
        $query->leftJoin('course', 'course_group.course_code=course.code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'parent_id' => $this->parent_id,
            'course_code' => $this->course_code
        ]);
        $query->andFilterWhere(['like', 'course_group.name', $this->name]);

        return $dataProvider;
    }
}
