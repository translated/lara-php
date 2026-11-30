<?php

namespace Lara;

class DocumentStyleguideSegment extends TextResult
{
    public static function fromResponse($response)
    {
        $matchTypes = [
            'adapted_to_matches' => NGMemoryMatch::class,
            'glossaries_matches' => NGGlossaryMatch::class
        ];
        foreach ($matchTypes as $field => $type) {
            if (isset($response[$field])) {
                foreach ($response[$field] as $index => $matches) {
                    $response[$field][$index] = array_map([$type, 'fromResponse'], $matches);
                }
            }
        }
        return parent::fromResponse($response);
    }
}
