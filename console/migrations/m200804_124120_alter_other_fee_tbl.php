<?php

use yii\db\Migration;

/**
 * Class m200804_124120_alter_other_fee_tbl
 */
class m200804_124120_alter_other_fee_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `other_fee`   
            CHANGE `module` `module` ENUM('RENEWAL_FEES','REGISTRATION','SHORT_FEE') CHARSET latin1 COLLATE latin1_swedish_ci NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200804_124120_alter_other_fee_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200804_124120_alter_other_fee_tbl cannot be reverted.\n";

        return false;
    }
    */
}
