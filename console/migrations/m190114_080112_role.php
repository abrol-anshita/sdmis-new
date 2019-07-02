<?php

use yii\db\Migration;

/**
 * Class m190114_080112_role
 */
class m190114_080112_role extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("INSERT INTO `role` (`id`, `name`) VALUES ('21', 'Student Eservice Maker');")->execute();
        $this->db->createCommand("INSERT INTO  `role` (`id`, `name`) VALUES ('22', 'Student Eservice Verifier');")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190114_080112_role cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190114_080112_role cannot be reverted.\n";

        return false;
    }
    */
}
