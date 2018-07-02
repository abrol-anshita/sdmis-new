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
        $query = CourseGroup::find()
                ->where('course_group.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => [
                    'parent_id',
                    'course_code',
                    'name',
                    'created_on' => [
                        'default' => SORT_DESC
                    ]
                ]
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
