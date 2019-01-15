<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Student;
/**
 * Description of StudyCenterSearch
 *
 * @author Amit Handa
 */
class StudyCenterShiftSearch extends Student
{   
    /** 
     ** @inheritdoc
     */
    public function rules()
    {
        return [
            [['study_center_id', 'course_code'], 'integer'],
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
        $query = Student::find()
                ->where('Student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO])
                        ->Andwhere('Student.study_center_id = :studyCenterId', [':studyCenterId' => $this->study_center_id]);
       
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        

        return $dataProvider;
    }
}
