<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pcp_batch_student".
 *
 * @property int $pcp_batch_id
 * @property int $pcp_calendar_id
 * @property int $student_id
 * @property int $modified_on
 *
 * @property PcpBatch $pcpBatch
 * @property PcpCalendar $pcpCalendar
 * @property Student $student
 */
class PcpBatchStudent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pcp_batch_student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pcp_batch_id', 'pcp_calendar_id', 'student_id'], 'required'],
            [['pcp_batch_id', 'pcp_calendar_id', 'student_id', 'modified_on'], 'integer'],
            [['pcp_batch_id', 'student_id', 'pcp_calendar_id'], 'unique', 'targetAttribute' => ['pcp_batch_id', 'student_id', 'pcp_calendar_id']],
            [['pcp_batch_id', 'pcp_calendar_id', 'student_id'], 'unique', 'targetAttribute' => ['pcp_batch_id', 'pcp_calendar_id', 'student_id']],
            [['pcp_batch_id'], 'exist', 'skipOnError' => true, 'targetClass' => PcpBatch::className(), 'targetAttribute' => ['pcp_batch_id' => 'id']],
            [['pcp_calendar_id'], 'exist', 'skipOnError' => true, 'targetClass' => PcpCalendar::className(), 'targetAttribute' => ['pcp_calendar_id' => 'id']],
            [['student_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::className(), 'targetAttribute' => ['student_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'pcp_batch_id' => 'Pcp Batch ID',
            'pcp_calendar_id' => 'Pcp Calendar ID',
            'student_id' => 'Student ID',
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
    public function getPcpCalendar()
    {
        return $this->hasOne(PcpCalendar::className(), ['id' => 'pcp_calendar_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudent()
    {
        return $this->hasOne(Student::className(), ['id' => 'student_id']);
    }
}
