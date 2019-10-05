<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "lookup_student_document".
 *
 * @property int $id
 * @property string $enrollment_no
 * @property int $is_photo
 * @property int $is_signature
 * @property string $photo_url
 * @property string $signature_url
 * @property int $is_existing_student
 */
class LookupStudentDocument extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'lookup_student_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['enrollment_no'], 'required'],
            [['is_photo', 'is_signature', 'is_existing_student'], 'integer'],
            [['photo_url', 'signature_url'], 'string'],
            [['enrollment_no'], 'string', 'max' => 16],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'is_photo' => Yii::t('app', 'Is Photo'),
            'is_signature' => Yii::t('app', 'Is Signature'),
            'photo_url' => Yii::t('app', 'Photo Url'),
            'signature_url' => Yii::t('app', 'Signature Url'),
            'is_existing_student' => Yii::t('app', 'Is Existing Student'),
        ];
    }
}
