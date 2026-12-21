<?php

namespace Lara;

use Lara\Internal\MediaTranslator;

class VideoTranslator
{
    /**
     * @var MediaTranslator
     */
    private $media;

    /**
     * @param $client Internal\HttpClient
     */
    public function __construct($client)
    {
        $this->media = new MediaTranslator($client, '/v2/video', Video::class);

        // Register the Media* aliases now: transcripts are built as AudioText*
        // objects, and the aliases only exist once their files are autoloaded.
        class_exists(MediaTextResult::class);
        class_exists(MediaTextSegment::class);
    }

    /**
     * @param $filepath string path to the video file to transcribe
     * @param $source string|null source language
     * @param $target string target language
     * @param $options AudioTranscriptOptions|null
     * @return Video
     * @throws LaraException
     */
    public function uploadForTranscription($filepath, $source, $target, $options = null)
    {
        return $this->media->uploadForTranscription($filepath, $source, $target, $options);
    }

    /**
     * @param $id string
     * @return Video
     * @throws LaraException
     */
    public function status($id)
    {
        return $this->media->status($id);
    }

    /**
     * @param $id string
     * @return MediaTextResult translated transcript; segments are MediaTextSegment
     * @throws LaraException
     */
    public function getTranslatedTranscript($id)
    {
        return $this->media->getTranslatedTranscript($id);
    }

    /**
     * @param $id string
     * @param $options SubtitleDownloadOptions|null
     * @return resource
     * @throws LaraException
     */
    public function download($id, $options = null)
    {
        return $this->media->download($id, $options);
    }
}
