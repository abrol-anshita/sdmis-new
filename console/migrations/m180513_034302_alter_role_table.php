<?php

use yii\db\Migration;

/**
 * Class m180513_034302_alter_role_table
 */
class m180513_034302_alter_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `role` ADD COLUMN `guid` VARCHAR(36) NULL AFTER `id`, ADD UNIQUE INDEX `role_guid` (`guid`); ")->execute();
    
        common\models\Role::updateAll(['guid' => 'c253e3be-090b-4256-afc2-1ff094fa7a56'], 'id=:id', [':id' => 1]);
        
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180513_034302_alter_role_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180513_034302_alter_role_table cannot be reverted.\n";

        return false;
    }
    */
}
