<?php

use yii\db\Migration;

/**
 * Class m180516_120251_alter_academic_year_tbl
 */
class m180516_120251_alter_academic_year_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `academic_year` DROP FOREIGN KEY `academic_year_created_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `academic_year` ADD CONSTRAINT `academic_year_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        $this->db->createCommand("ALTER TABLE `academic_year` DROP FOREIGN KEY `academic_year_modified_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `academic_year` ADD CONSTRAINT `academic_year_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        
        $this->db->createCommand("ALTER TABLE `academic_year`
                ADD COLUMN `code` VARCHAR(10) NULL AFTER `name`;")->execute();
        $this->db->createCommand("ALTER TABLE `nios`.`academic_year`   
                ADD  UNIQUE INDEX `academic_year_code` (`code`);
              ")->execute();
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_120251_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_120251_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }
    */
}
