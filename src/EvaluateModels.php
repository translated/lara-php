<?php

namespace Lara;

/** Model map with array-style lookup and exact string names during iteration and JSON serialization. */
class EvaluateModels extends \ArrayObject
{
    #[\ReturnTypeWillChange]
    public function getIterator()
    {
        foreach (parent::getIterator() as $name => $value) {
            yield (string) $name => $value;
        }
    }
}
