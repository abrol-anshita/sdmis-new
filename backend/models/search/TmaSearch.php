<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Tma;

/**
 * Description of TmaSearch
 *
 * @author Hp
 */
class TmaSearch extends Tma
{
    public $pagesize;
    public $search;
    public $subject_code;
    public $medium_code;
    public $academic_year_code;
    public $is_verified;
    public $course_code;
    public $is_active;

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
        $myRules = [
            [['search'], 'string'],
            [['pagesize'], 'safe'],
            [['subject_code', 'medium_code', 'academic_year_code', 'is_verified', 'course_code', 'is_active'], 'integer']
        ];

        return $myRules;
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
            'tma.*',
            'academic_year.name as academicYearName',
            new \yii\db\Expression("CONCAT(subject.code,'-', subject.name)as subjectCodeAndName"),
            new \yii\db\Expression("CONCAT(medium.code,'-', medium.name)as mediumCodeAndName"),
            new \yii\db\Expression("CONCAT(medium.code,'-', medium.name)as mediumCodeAndName"),
            'media.filename as mediaFilename',
            'media.cdn_path as mediaCdnPath',
        ];
        $query = Tma::find()
            ->select($selectCols)
            ->leftJoin('subject', 'subject.code = tma.subject_code')
            ->leftJoin('academic_year', 'academic_year.code = tma.academic_year_code')
            ->leftJoin('medium', 'medium.code = tma.medium_code')
            ->leftJoin('media', 'media.id = tma.media_id');

        $this->load($params);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ($this->pagesize > 0) ? $this->pagesize : Yii::$app->params['paginationLimit']
            ],
        ]);


        $query->andFilterWhere([
            'tma.is_deleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'tma.medium_code' => $this->medium_code,
            'tma.subject_code' => $this->subject_code,
            'tma.academic_year_code' => $this->academic_year_code,
            'is_verified' => $this->is_verified,
            'tma.is_active' => $this->is_active

        ]);
        $query->orderBy(['tma.created_on' => SORT_DESC]);

        return $dataProvider;
    }

    public function searchCourse($params)
    {

        $query = Tma::find()
            ->leftJoin('subject', 'subject.code = tma.subject_code')
            ->leftJoin('course', 'course.code = subject.course_code');

        $this->load($params);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ($this->pagesize > 0) ? $this->pagesize : Yii::$app->params['paginationLimit']
            ],
        ]);


        $query->andFilterWhere([

            'subject.course_code' => $this->course_code,
        ]);


        return $dataProvider;
    }
}
