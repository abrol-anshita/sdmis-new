<?php

use yii\db\Migration;

/**
 * Class m180522_103510_alter_course_group_tbl
 */
class m180522_103510_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group`   
            CHANGE `course_id` `course_code` SMALLINT(10) NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_group`   
            DROP INDEX `course_group_course_id`,
            ADD  INDEX `course_group_course_code` (`course_code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `course_group` 
            ADD CONSTRAINT `course_group_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE NO ACTION,
            DROP FOREIGN KEY `course_group_course_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_103510_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_103510_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
