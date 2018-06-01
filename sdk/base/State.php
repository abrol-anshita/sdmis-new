<?php

namespace sdk\base;

/**
 * Description of State
 *
 * @author Pawan
 */
class State
{

    public function getState($stateCode)
    {
        $states = \common\models\location\State::findByCode($stateCode);
        return $states;
    }

}
