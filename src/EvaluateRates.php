<?php

namespace Lara;

/** Verdict rates range from 0 to 1 and are null when no sources complete. */
class EvaluateRates implements \JsonSerializable
{
    private $passRate;
    private $failRate;
    private $unknownRate;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->passRate = $response['pass_rate'];
        $result->failRate = $response['fail_rate'];
        $result->unknownRate = $response['unknown_rate'];
        return $result;
    }

    /** @return float|null */
    public function getPassRate()
    {
        return $this->passRate;
    }

    /** @return float|null */
    public function getFailRate()
    {
        return $this->failRate;
    }

    /** @return float|null */
    public function getUnknownRate()
    {
        return $this->unknownRate;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return get_object_vars($this);
    }
}
