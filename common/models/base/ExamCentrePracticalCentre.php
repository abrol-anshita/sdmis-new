<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "exam_centre_practical_centre".
 *
 * @property int $id
 * @property int $exam_centre_code
 * @property int $practical_exam_centre_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 * @property ExamCenter $examCentreCode
 * @property ExamCentrePractical $practicalExamCentreCode
 */
class ExamCentrePracticalCentre extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'exam_centre_practical_centre';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['exam_centre_code', 'practical_exam_centre_code'], 'required'],
            [['exam_centre_code', 'practical_exam_centre_code', 'is_active', 'is_deleted', 'created_by', 'created_on'], 'integer'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['exam_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCenter::className(), 'targetAttribute' => ['exam_centre_code' => 'code']],
            [['practical_exam_centre_code'], 'exist', 'skipOnError' => true, 'targetClass' => ExamCentrePractical::className(), 'targetAttribute' => ['practical_exam_centre_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'exam_centre_code' => 'Exam Centre Code',
            'practical_exam_centre_code' => 'Practical Exam Centre Code',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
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
     * Gets query for [[ExamCentreCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCentreCode()
    {
        return $this->hasOne(ExamCenter::className(), ['code' => 'exam_centre_code']);
    }

    /**
     * Gets query for [[PracticalExamCentreCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPracticalExamCentreCode()
    {
        return $this->hasOne(ExamCentrePractical::className(), ['code' => 'practical_exam_centre_code']);
    }
}
