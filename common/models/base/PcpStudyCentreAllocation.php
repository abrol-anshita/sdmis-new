<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "pcp_study_centre_allocation".
 *
 * @property int $id
 * @property string $guid
 * @property int $academic_year_code
 * @property int $block_code
 * @property int $study_centre_id
 * @property int|null $course_code
 * @property int|null $pcp_centre_id
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $modified_by
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Course $courseCode
 * @property User $createdBy
 * @property User $modifiedBy
 * @property StudyCenter $pcpCentre
 * @property StudyCenter $studyCentre
 */
class PcpStudyCentreAllocation extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pcp_study_centre_allocation';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['guid', 'academic_year_code', 'block_code', 'study_centre_id'], 'required'],
            [['academic_year_code', 'block_code', 'study_centre_id', 'course_code', 'pcp_centre_id', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['guid'], 'unique'],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::className(), 'targetAttribute' => ['course_code' => 'code']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::className(), 'targetAttribute' => ['block_code' => 'code']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::className(), 'targetAttribute' => ['academic_year_code' => 'code']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['pcp_centre_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['pcp_centre_id' => 'id']],
            [['study_centre_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::className(), 'targetAttribute' => ['study_centre_id' => 'id']],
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
            'academic_year_code' => 'Academic Year Code',
            'block_code' => 'Block Code',
            'study_centre_id' => 'Study Centre ID',
            'course_code' => 'Course Code',
            'pcp_centre_id' => 'Pcp Centre ID',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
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
     * Gets query for [[ModifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * Gets query for [[PcpCentre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCentre()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'pcp_centre_id']);
    }

    /**
     * Gets query for [[StudyCentre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCentre()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_centre_id']);
    }
}
