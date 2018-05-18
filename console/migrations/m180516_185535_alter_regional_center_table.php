<?php

use yii\db\Migration;

/**
 * Class m180516_185535_alter_regional_center_table
 */
class m180516_185535_alter_regional_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
           $this->db->createCommand("RENAME TABLE `nios_v1`.`regional_center` TO `nios_v1`.`regional`; ")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_185535_alter_regional_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_185535_alter_regional_center_table cannot be reverted.\n";

        return false;
    }
    */
}
