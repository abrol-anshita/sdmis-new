<?php

use yii\db\Migration;

/**
 * Class m180518_095414_alter_course_tbl
 */
class m180518_095414_alter_course_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand('ALTER TABLE `course_group` DROP FOREIGN KEY `course_group_course_id`;  ');
        $this->db->createCommand('ALTER TABLE `course_group_subject` DROP FOREIGN KEY `course_group_subject_course_id`; ');
        
        
        $this->db->createCommand("ALTER TABLE `course`   
                CHANGE `id` `id` INT(11) NULL,
                CHANGE `code` `code` SMALLINT(10) NOT NULL, 
                DROP PRIMARY KEY,
                ADD PRIMARY KEY (`code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `course` DROP FOREIGN KEY `course_created_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `course` ADD CONSTRAINT `course_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        $this->db->createCommand("ALTER TABLE `course` DROP FOREIGN KEY `course_modified_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `course` ADD CONSTRAINT `course_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_095414_alter_course_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_095414_alter_course_tbl cannot be reverted.\n";

        return false;
    }
    */
}
