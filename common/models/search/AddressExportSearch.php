<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Student;

class AddressExportSearch extends Student
{
    public $type;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type'],'required'],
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
    public function search($params, $isArray = false)
    {
        $query = Student::find()
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);
        
        $this->load($params);
        
        $query->andFilterWhere([
            'academic_year' => $this->academic_year_code,
            'stream_code' => $this->stream_code,
            'block_code' => $this->block_code
        ]);
        
        if (isset($isArray)&& !empty($isArray)) {
            return $query->asArray()->all();
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        
        return $dataProvider;
    }
}
