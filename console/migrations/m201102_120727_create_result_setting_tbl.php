<?php

use yii\db\Migration;

/**
 * Class m201102_120727_create_result_setting_tbl
 */
class m201102_120727_create_result_setting_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `result_setting` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `search_result_heading` varchar(255) DEFAULT NULL,
                `result_detail_heading` varchar(255) DEFAULT NULL,
                `created_at` int(11) DEFAULT NULL,
                `updated_at` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`)
              ) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201102_120727_create_result_setting_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201102_120727_create_result_setting_tbl cannot be reverted.\n";

        return false;
    }
    */
}
