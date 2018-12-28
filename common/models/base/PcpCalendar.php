<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pcp_calendar".
 *
 * @property int $id
 * @property string $guid
 * @property int $pcp_batch_id
 * @property string $date
 * @property string $start_time
 * @property string $end_time
 * @property string $tutor_name
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 *
 * @property PcpBatch $pcpBatch
 * @property User $createdBy
 * @property User $modifiedBy
 */
class PcpCalendar extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pcp_calendar';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'date', 'start_time', 'end_time', 'tutor_name'], 'required'],
            [['pcp_batch_id', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['date'], 'safe'],
            [['guid'], 'string', 'max' => 36],
            [['start_time', 'end_time'], 'string', 'max' => 10],
            [['tutor_name'], 'string', 'max' => 255],
            [['guid'], 'unique'],
            [['pcp_batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => PcpBatch::className(), 'targetAttribute' => ['pcp_batch_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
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
            'guid' => 'Guid',
            'pcp_batch_id' => 'Pcp Batch ID',
            'date' => 'Date',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'tutor_name' => 'Tutor Name',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatch()
    {
        return $this->hasOne(PcpBatch::className(), ['id' => 'pcp_batch_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
