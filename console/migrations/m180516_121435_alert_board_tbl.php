<?php

use yii\db\Migration;

/**
 * Class m180516_121435_alert_board_tbl
 */
class m180516_121435_alert_board_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `board` DROP FOREIGN KEY `board_created_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `board` ADD CONSTRAINT `board_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        $this->db->createCommand("ALTER TABLE `board` DROP FOREIGN KEY `board_modified_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `board` ADD CONSTRAINT `board_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        
        $this->db->createCommand("ALTER TABLE `board`   
            ADD COLUMN `code` VARCHAR(10) NULL AFTER `name`;
          ")->execute();
        
        $this->db->createCommand("ALTER TABLE `nios`.`board`   
            ADD  UNIQUE INDEX `board_code` (`code`);
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_121435_alert_board_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_121435_alert_board_tbl cannot be reverted.\n";

        return false;
    }
    */
}
