<?php

namespace Lara;

/*
 * Shared transcript type for audio and video jobs: an alias of AudioTextSegment,
 * so both names refer to the same class and existing callers keep working.
 * Lives in its own file so Composer's PSR-4 autoloader finds it whichever
 * name is referenced first.
 */
if (!class_exists('Lara\MediaTextSegment', false)) {
    class_alias('Lara\AudioTextSegment', 'Lara\MediaTextSegment');
}

if (false) {
    /**
     * IDE stub only, never declared at runtime: MediaTextSegment is an alias of AudioTextSegment.
     */
    class MediaTextSegment extends AudioTextSegment
    {
    }
}
