<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_on_demand_practical".
 *
 * @property int $id
 * @property string $guid
 * @property int $exam_on_demand_id
 * @property string|null $attendance_type
 * @property float|null $practical_marks
 * @property int|null $modified_by
 * @property int|null $modified_on
 * @property int|null $created_on
 * @property int|null $created_by
 *
 * @property User $createdBy
 * @property ExamOnDemand $examOnDemand
 * @property User $modifiedBy
 */
class ExamOnDemandPractical extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_on_demand_practical';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'exam_on_demand_id'], 'required'],
            [['exam_on_demand_id', 'modified_by', 'modified_on', 'created_on', 'created_by'], 'integer'],
            [['attendance_type'], 'string'],
            [['practical_marks'], 'number'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['exam_on_demand_id'], 'exist', 'skipOnError' => true, 'targetClass' => ExamOnDemand::className(), 'targetAttribute' => ['exam_on_demand_id' => 'id']],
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
            'exam_on_demand_id' => 'Exam On Demand ID',
            'attendance_type' => 'Attendance Type',
            'practical_marks' => 'Practical Marks',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'created_by' => 'Created By',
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
     * Gets query for [[ExamOnDemand]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemand()
    {
        return $this->hasOne(ExamOnDemand::className(), ['id' => 'exam_on_demand_id']);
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
}
