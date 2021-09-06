<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "mst_event".
 *
 * @property int $id
 * @property string $guid
 * @property int|null $type
 * @property string $name
 * @property int|null $media_id
 * @property string|null $external_link
 * @property string $start_date
 * @property string $end_date
 * @property int $is_active
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property Media $media
 */
class MstEvent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mst_event';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'start_date', 'end_date'], 'required'],
            [['type', 'media_id', 'is_active', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['name', 'external_link'], 'string', 'max' => 255],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'type' => 'Type',
            'name' => 'Name',
            'media_id' => 'Media ID',
            'external_link' => 'External Link',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'is_active' => 'Is Active',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[Media]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }
}
