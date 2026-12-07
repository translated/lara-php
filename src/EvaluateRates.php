<?php

namespace Lara;

/** Verdict rates range from 0 to 1 and are null when no sources complete. */
class EvaluateRates implements \JsonSerializable
{
    private $passRate;
    private $failRate;
    private $unknownRate;
    private $marginOfError;
    private $confidenceInterval;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->passRate = $response['pass_rate'];
        $result->failRate = $response['fail_rate'];
        $result->unknownRate = $response['unknown_rate'];
        $result->marginOfError = isset($response['margin_of_error']) ? $response['margin_of_error'] : null;
        if (isset($response['confidence_interval'])) {
            $result->confidenceInterval = EvaluateConfidenceInterval::fromResponse($response['confidence_interval']);
        }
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

    /** @return float|null */
    public function getMarginOfError()
    {
        return $this->marginOfError;
    }

    /** @return EvaluateConfidenceInterval|null */
    public function getConfidenceInterval()
    {
        return $this->confidenceInterval;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return get_object_vars($this);
    }
}
