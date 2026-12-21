<?php

namespace Lara;

use Lara\Internal\MediaTranslator;

class AudioTranslator
{
    /**
     * @var MediaTranslator
     */
    private $media;
    private $pollingInterval = 2;

    /**
     * @param $client Internal\HttpClient
     */
    public function __construct($client)
    {
        $this->media = new MediaTranslator($client, '/v2/audio', Audio::class);
    }

    /**
     * @param $filepath string path to the audio file to translate
     * @param $source string|null source language
     * @param $target string target language
     * @param $options AudioTranslateOptions|null
     * @return Audio
     * @throws LaraException
     */
    public function upload($filepath, $source, $target, $options = null)
    {
        return $this->media->upload($filepath, $source, $target, $options);
    }

    /**
     * @param $id string
     * @return Audio
     * @throws LaraException
     */
    public function status($id)
    {
        return $this->media->status($id);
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

    /**
     * @param $filepath string
     * @param $source string
     * @param $target string
     * @param $options AudioTranslateOptions|null
     * @return resource
     * @throws LaraException
     * @throws LaraTimeoutException
     */
    public function translate($filepath, $source, $target, $options = null)
    {
        $audio = $this->upload($filepath, $source, $target, $options);

        $maxWaitTime = 900; // 15 minutes
        $startTime = time();
        while (time() - $startTime < $maxWaitTime) {
            sleep($this->pollingInterval);

            $audio = $this->status($audio->getId());

            if ($audio->getStatus() === AudioStatus::TRANSLATED) {
                return $this->download($audio->getId());
            }
            if ($audio->getStatus() === AudioStatus::ERROR) {
                throw new LaraApiException(500, "AudioError", $audio->getErrorReason());
            }
        }

        throw new LaraTimeoutException();
    }

    /**
     * @param $filepath string path to the audio file to transcribe
     * @param $source string|null source language
     * @param $target string target language
     * @param $options AudioTranscriptOptions|null
     * @return Audio
     * @throws LaraException
     */
    public function uploadForTranscription($filepath, $source, $target, $options = null)
    {
        return $this->media->uploadForTranscription($filepath, $source, $target, $options);
    }

    /**
     * @param $id string
     * @return AudioTextResult
     * @throws LaraException
     */
    public function getTranslatedTranscript($id)
    {
        return $this->media->getTranslatedTranscript($id);
    }

    /**
     * @param $filepath string
     * @param $source string|null
     * @param $target string
     * @param $options AudioTranscriptOptions|null
     * @return AudioTextResult
     * @throws LaraException
     * @throws LaraTimeoutException
     */
    public function translateTranscript($filepath, $source, $target, $options = null)
    {
        $audio = $this->uploadForTranscription($filepath, $source, $target, $options);

        $maxWaitTime = 900; // 15 minutes
        $startTime = time();
        while (time() - $startTime < $maxWaitTime) {
            sleep($this->pollingInterval);

            $audio = $this->status($audio->getId());

            if ($audio->getStatus() === AudioStatus::TRANSLATED) {
                return $this->getTranslatedTranscript($audio->getId());
            }
            if ($audio->getStatus() === AudioStatus::ERROR) {
                throw new LaraApiException(500, "AudioError", $audio->getErrorReason());
            }
        }

        throw new LaraTimeoutException();
    }
}
