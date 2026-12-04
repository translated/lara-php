<?php

namespace Lara;

class EvaluateResponse implements \JsonSerializable
{
    private $results;
    private $summary;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->results = array_map([EvaluateResult::class, 'fromResponse'], $response['results']);
        if (isset($response['summary'])) {
            $result->summary = EvaluateSummary::fromResponse($response['summary']);
        }
        return $result;
    }

    /** @return EvaluateResult[] */
    public function getResults()
    {
        return $this->results;
    }

    /** @return EvaluateSummary|null */
    public function getSummary()
    {
        return $this->summary;
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return get_object_vars($this);
    }
}
