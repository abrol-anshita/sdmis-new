<?php

use yii\db\Migration;

/**
 * Class m180608_032852_alter_student_table
 */
class m180608_032852_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `auth_key` VARCHAR(32) NULL AFTER `study_center_code`, ADD COLUMN `api_auth_token` VARCHAR(255) NULL AFTER `auth_key`, ADD COLUMN `password_hash` VARCHAR(255) NULL AFTER `api_auth_token`, ADD COLUMN `password_reset_token` VARCHAR(255) NULL AFTER `password_hash`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180608_032852_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180608_032852_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
