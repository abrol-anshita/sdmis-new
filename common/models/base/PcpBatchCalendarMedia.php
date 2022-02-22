<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pcp_batch_calendar_media".
 *
 * @property int $id
 * @property int $pcp_batch_id
 * @property int $pcp_calendar_id
 * @property int $media_id
 * @property int $type
 * @property int|null $is_deleted
 * @property int|null $status
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 *
 * @property User $createdBy
 * @property Media $media
 * @property User $modifiedBy
 * @property PcpBatch $pcpBatch
 * @property PcpCalendar $pcpCalendar
 */
class PcpBatchCalendarMedia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pcp_batch_calendar_media';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pcp_batch_id', 'pcp_calendar_id', 'media_id', 'type'], 'required'],
            [['pcp_batch_id', 'pcp_calendar_id', 'media_id', 'type', 'is_deleted', 'status', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['pcp_batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => PcpBatch::className(), 'targetAttribute' => ['pcp_batch_id' => 'id']],
            [['pcp_calendar_id'], 'exist', 'skipOnError' => true, 'targetClass' => PcpCalendar::className(), 'targetAttribute' => ['pcp_calendar_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pcp_batch_id' => 'Pcp Batch ID',
            'pcp_calendar_id' => 'Pcp Calendar ID',
            'media_id' => 'Media ID',
            'type' => 'Type',
            'is_deleted' => 'Is Deleted',
            'status' => 'Status',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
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

    /**
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[PcpBatch]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatch()
    {
        return $this->hasOne(PcpBatch::className(), ['id' => 'pcp_batch_id']);
    }

    /**
     * Gets query for [[PcpCalendar]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCalendar()
    {
        return $this->hasOne(PcpCalendar::className(), ['id' => 'pcp_calendar_id']);
    }
}
