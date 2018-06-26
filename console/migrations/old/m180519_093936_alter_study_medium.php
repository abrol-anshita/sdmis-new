<?php

use yii\db\Migration;

/**
 * Class m180519_093936_alter_study_medium
 */
class m180519_093936_alter_study_medium extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("  ALTER TABLE `study_medium`   
            DROP COLUMN `id`, 
            ADD COLUMN `course_code` SMALLINT NULL AFTER `code`, 
            ADD  INDEX `medium_course_code` (`course_code`),
            ADD CONSTRAINT `medium_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;

            RENAME TABLE `study_medium` TO `medium`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_093936_alter_study_medium cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_093936_alter_study_medium cannot be reverted.\n";

        return false;
    }
    */
}
