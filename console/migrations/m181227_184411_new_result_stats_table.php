<?php

use yii\db\Migration;

/**
 * Class m181227_184411_new_result_stats_table
 */
class m181227_184411_new_result_stats_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `result_stats`( `id` INT NOT NULL AUTO_INCREMENT, `media_id` INT, `file_name` VARCHAR(255), `total_record` INT, `success_record` INT, `failed_record` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`), CONSTRAINT `result_stats_media_id` FOREIGN KEY (`media_id`) REFERENCES `media`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181227_184411_new_result_stats_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181227_184411_new_result_stats_table cannot be reverted.\n";

        return false;
    }
    */
}
