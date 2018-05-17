<?php

use yii\db\Migration;

/**
 * Class m180517_122643_alter_study_medium_tbl
 */
class m180517_122643_alter_study_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_medium`   
            CHANGE `id` `id` INT(11) NULL,
            ADD COLUMN `code` SMALLINT(10) NOT NULL AFTER `name`, 
            DROP PRIMARY KEY,
            ADD PRIMARY KEY (`code`);")->execute();
        
        $this->db->createCommand()->execute("ALTER TABLE `study_medium` DROP FOREIGN KEY `study_medium_created_by`;");
        $this->db->createCommand()->execute("ALTER TABLE `study_medium` ADD CONSTRAINT `study_medium_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;");
        $this->db->createCommand()->execute("ALTER TABLE `study_medium` DROP FOREIGN KEY `study_medium_modified_by`;");
        $this->db->createCommand()->execute("ALTER TABLE `study_medium` ADD CONSTRAINT `study_medium_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_122643_alter_study_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_122643_alter_study_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
