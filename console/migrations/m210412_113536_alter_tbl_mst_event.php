<?php

use yii\db\Migration;

/**
 * Class m210412_113536_alter_tbl_mst_event
 */
class m210412_113536_alter_tbl_mst_event extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `mst_event`   
        CHANGE `media_id` `media_id` INT(11) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210412_113536_alter_tbl_mst_event cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210412_113536_alter_tbl_mst_event cannot be reverted.\n";

        return false;
    }
    */
}
