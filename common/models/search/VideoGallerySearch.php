<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\VideoGallery;
use yii\data\ActiveDataProvider;

/**
 * Description of VideoGallerySearch
 *
 * @author Nitish
 */
class VideoGallerySearch extends Model
{
    public $title;
    public $status;
    
    public function rules()
    {
        return [
            ['status', 'integer'],
            ['title', 'string']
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
        $query = VideoGallery::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'is_active' => $this->status
        ]);
        $query->andFilterWhere(['like', 'video_gallery.title', $this->title]);
        
        return $dataProvider;
    }
}
