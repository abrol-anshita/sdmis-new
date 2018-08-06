<?php

use yii\db\Migration;

/**
 * Class m180806_135622_alter_student_table
 */
class m180806_135622_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $studentModel = \common\models\Student::find()
                ->where('password_hash IS NULL')
                ->all();
        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $student->generateAuthKey();
                $student->api_auth_token = \Yii::$app->security->generateRandomString();
                $student->setPassword($student->mobile_no);
                $student->save();
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180806_135622_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180806_135622_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
