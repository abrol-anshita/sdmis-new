<?php

use yii\db\Migration;

/**
 * Class m180517_125701_alter_subject_tbl
 */
class m180517_125701_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject` DROP FOREIGN KEY `course_group_subject_subject_id`; ")->execute();
        
        $this->db->createCommand("ALTER TABLE `subject`   
            CHANGE `id` `id` INT(11) NULL,
            CHANGE `code` `code` SMALLINT(10) NOT NULL, 
            DROP PRIMARY KEY,
            ADD PRIMARY KEY (`code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `subject` DROP FOREIGN KEY `subject_created_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `subject` ADD CONSTRAINT `subject_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        $this->db->createCommand("ALTER TABLE `subject` DROP FOREIGN KEY `subject_modified_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `subject` ADD CONSTRAINT `subject_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_125701_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_125701_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
