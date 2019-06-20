<?php

use yii\db\Migration;

/**
 * Class m190620_064755_insert_role
 */
class m190620_064755_insert_role extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("INSERT INTO `role` (`id`, `name`) VALUES ('28', 'All RC'); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190620_064755_insert_role cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190620_064755_insert_role cannot be reverted.\n";

        return false;
    }
    */
}
