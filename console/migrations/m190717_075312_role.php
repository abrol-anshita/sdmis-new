<?php

use yii\db\Migration;

/**
 * Class m190717_075312_role
 */
class m190717_075312_role extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("INSERT INTO  `role` (`id`, `name`) VALUES ('29', 'Asst SSS'); ")->execute();
        $this->db->createCommand("INSERT INTO  `role` (`id`, `name`) VALUES ('30', 'SO SSS');")->execute();
        $this->db->createCommand("INSERT INTO  `role` (`id`, `name`) VALUES ('31', 'JD SSS');")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190717_075312_role cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190717_075312_role cannot be reverted.\n";

        return false;
    }
    */
}
