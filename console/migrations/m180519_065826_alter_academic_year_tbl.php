<?php

use yii\db\Migration;

/**
 * Class m180519_065826_alter_academic_year_tbl
 */
class m180519_065826_alter_academic_year_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `academic_year`   
            DROP COLUMN `id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_065826_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_065826_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }
    */
}
