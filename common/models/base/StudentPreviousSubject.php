<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student_previous_subject".
 *
 * @property int $student_id
 * @property int $subject_code
 * @property string $subject_name
 * @property int $is_transfer_of_credit
 * @property double $transfer_of_credit_thory_mark
 * @property double $transfer_of_credit_practical_mark
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 */
class StudentPreviousSubject extends \yii\db\ActiveRecord {

    public static function primaryKey() {
        return ['student_id', 'subject_code'];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'student_previous_subject';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['student_id', 'subject_code', 'is_transfer_of_credit', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['transfer_of_credit_thory_mark', 'transfer_of_credit_practical_mark'], 'number'],
            [['subject_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'student_id' => Yii::t('app', 'Student ID'),
            'subject_code' => Yii::t('app', 'Subject Code'),
            'subject_name' => Yii::t('app', 'Subject Name'),
            'is_transfer_of_credit' => Yii::t('app', 'Is Transfer Of Credit'),
            'transfer_of_credit_thory_mark' => Yii::t('app', 'Transfer Of Credit Thory Mark'),
            'transfer_of_credit_practical_mark' => Yii::t('app', 'Transfer Of Credit Practical Mark'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

}
