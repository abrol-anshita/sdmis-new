<?php

namespace common\components;

use Yii;

/**
 * Description of TemplateComponent
 *
 * @author Ravi Sikarwar
 */
class TemplateComponent extends \yii\base\Component
{

    public $templateContent;

    public function buildTemplate($params = [])
    {
        //replace template var with value
        $token = [
            'username' => 'abc',
            'firstname' => 'abc',
            'password' => 'abc',
        ];
        $pattern = '{{%s}}';
        foreach ($token as $key => $val) {
            $varMap[sprintf($pattern, $key)] = $val;
        }

        $this->templateContent = strtr($params['content'], $varMap);
    }

}
