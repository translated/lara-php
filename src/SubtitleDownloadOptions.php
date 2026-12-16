<?php

namespace Lara;

class SubtitleDownloadOptions
{
    private $outputFormat = null;

    public function __construct($options = [])
    {
        if (isset($options['outputFormat']))
            $this->setOutputFormat($options['outputFormat']);
    }

    /**
     * Subtitle format for a transcript job.
     * Leave it null to download the dubbed audio, or the default SRT for transcripts.
     *
     * @param $outputFormat string|null "srt" or "vtt"
     */
    public function setOutputFormat($outputFormat)
    {
        $this->outputFormat = $outputFormat;
    }

    /**
     * @return string|null
     */
    public function getOutputFormat()
    {
        return $this->outputFormat;
    }

    /**
     * @return array
     */
    public function toParams() {
        $params = [];
        if ($this->outputFormat) {
            $params['output_format'] = $this->outputFormat;
        }
        return $params;
    }
}
