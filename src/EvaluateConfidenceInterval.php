<?php

namespace Lara;

class EvaluateConfidenceInterval implements \JsonSerializable
{
    private $lower;
    private $upper;

    public static function fromResponse($response)
    {
        $interval = new self();
        $interval->lower = $response['lower'];
        $interval->upper = $response['upper'];
        return $interval;
    }

    /** @return float */
    public function getLower()
    {
        return $this->lower;
    }

    /** @return float */
    public function getUpper()
    {
        return $this->upper;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return get_object_vars($this);
    }
}
