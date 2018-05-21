<?php

use yii\db\Migration;

/**
 * Class m180519_081943_alter_subject_tbl
 */
class m180519_081943_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`  
            DROP FOREIGN KEY `course_group_subject_subject_id`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `subject`   
            DROP COLUMN `id`, 
            ADD COLUMN `course_code` SMALLINT NULL AFTER `code`, 
            ADD  INDEX `subject_course_code` (`course_code`),
            ADD CONSTRAINT `subject_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_081943_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_081943_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
