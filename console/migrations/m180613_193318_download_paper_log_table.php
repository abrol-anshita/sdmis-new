<?php

use yii\db\Migration;

/**
 * Class m180613_193318_download_paper_log_table
 */
class m180613_193318_download_paper_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `download_examination_paper`( `id` INT NOT NULL AUTO_INCREMENT, `examination_paper_id` INT, `user_id` INT, `ipaddress` VARCHAR(255), `datetime` DATETIME, `useragent` VARCHAR(255), `origin` VARCHAR(255), `created_on` INT, PRIMARY KEY (`id`), CONSTRAINT `download_examination_paper_id` FOREIGN KEY (`examination_paper_id`) REFERENCES `examination_paper`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE, FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180613_193318_download_paper_log_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180613_193318_download_paper_log_table cannot be reverted.\n";

        return false;
    }
    */
}
