<?php

namespace Lara;

/*
 * Shared transcript type for audio and video jobs: an alias of AudioTextResult,
 * so both names refer to the same class and existing callers keep working.
 * Lives in its own file so Composer's PSR-4 autoloader finds it whichever
 * name is referenced first.
 */
if (!class_exists('Lara\MediaTextResult', false)) {
    class_alias('Lara\AudioTextResult', 'Lara\MediaTextResult');
}

if (false) {
    /**
     * IDE stub only, never declared at runtime: MediaTextResult is an alias of AudioTextResult.
     */
    class MediaTextResult extends AudioTextResult
    {
    }
}
