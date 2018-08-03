<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "sc_study_mediums".
 *
 * @property int $id
 * @property int $study_medium_id
 * @property int $study_center_id
 * @property string $created_on
 * @property string $modified
 */
class ScStudyMediums extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'sc_study_mediums';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['study_medium_id', 'study_center_id', 'created_on', 'modified'], 'required'],
            [['study_medium_id', 'study_center_id'], 'integer'],
            [['created_on', 'modified'], 'safe'],
            [['study_medium_id', 'study_center_id'], 'unique', 'targetAttribute' => ['study_medium_id', 'study_center_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'study_medium_id' => 'Study Medium ID',
            'study_center_id' => 'Study Center ID',
            'created_on' => 'Created On',
            'modified' => 'Modified',
        ];
    }
}
