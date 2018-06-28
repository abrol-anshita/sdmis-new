<?php

use yii\db\Migration;

/**
 * Class m180628_073006_alter_regional_tbl
 */
class m180628_073006_alter_regional_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `regional`   
            DROP COLUMN `user_id`, 
            DROP INDEX `regional_user_id`,
            DROP FOREIGN KEY `regional_user_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_073006_alter_regional_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_073006_alter_regional_tbl cannot be reverted.\n";

        return false;
    }
    */
}
