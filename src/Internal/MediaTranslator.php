<?php

namespace Lara\Internal;

/**
 * Shared implementation of the audio and video translators.
 * The job class (e.g. Lara\Audio or Lara\Video) decides what upload and status return.
 */
class MediaTranslator
{
    /**
     * @var HttpClient
     */
    private $client;
    private $s3Client;
    private $basePath;
    private $jobClass;

    /**
     * @param $client HttpClient
     * @param $basePath string route prefix, e.g. "/v2/audio"
     * @param $jobClass string class with a static fromResponse($response) method
     */
    public function __construct($client, $basePath, $jobClass)
    {
        $this->client = $client;
        $this->basePath = $basePath;
        $this->jobClass = $jobClass;
        $this->s3Client = new S3Client();
    }

    /**
     * @param $filepath string
     * @param $source string|null
     * @param $target string
     * @param $options \Lara\AudioTranslateOptions|null
     * @return mixed an instance of the job class
     * @throws \Lara\LaraException
     */
    public function upload($filepath, $source, $target, $options = null)
    {
        return $this->createJob('/translate', $filepath, $source, $target, $options, false);
    }

    /**
     * @param $filepath string
     * @param $source string|null
     * @param $target string
     * @param $options \Lara\AudioTranscriptOptions|null
     * @return mixed an instance of the job class
     * @throws \Lara\LaraException
     */
    public function uploadForTranscription($filepath, $source, $target, $options = null)
    {
        return $this->createJob('/translate-transcript', $filepath, $source, $target, $options, true);
    }

    /**
     * @param $id string
     * @return mixed an instance of the job class
     * @throws \Lara\LaraException
     */
    public function status($id)
    {
        $jobClass = $this->jobClass;
        return $jobClass::fromResponse($this->client->get("{$this->basePath}/$id"));
    }

    /**
     * @param $id string
     * @param $options \Lara\SubtitleDownloadOptions|null
     * @return resource
     * @throws \Lara\LaraException
     */
    public function download($id, $options = null)
    {
        $data = null;
        if ($options) {
            $data = [];
            foreach (array_filter($options->toParams()) as $key => $value) {
                $data[$key] = $value;
            }
        }

        $s3Url = S3DownloadParams::fromResponse($this->client->get("{$this->basePath}/$id/download-url", $data));

        return $this->s3Client->download($s3Url->getUrl());
    }

    /**
     * @param $id string
     * @return \Lara\AudioTextResult the same class as \Lara\MediaTextResult (alias)
     * @throws \Lara\LaraException
     */
    public function getTranslatedTranscript($id)
    {
        return \Lara\AudioTextResult::fromResponse($this->client->get("{$this->basePath}/$id/translated-transcript"));
    }

    private function createJob($route, $filepath, $source, $target, $options, $filterOptions)
    {
        $filename = basename($filepath);

        $s3Upload = S3UploadParams::fromResponse($this->client->get($this->basePath . '/upload-url', ['filename' => $filename]));

        $this->s3Client->upload($s3Upload->getUrl(), $s3Upload->getFields(), $filepath);

        $data = [
            "source" => $source,
            "target" => $target,
            "s3key" => $s3Upload->getFields()['key']
        ];
        $headers = [];

        if ($options) {
            $params = $filterOptions ? array_filter($options->toParams()) : $options->toParams();
            foreach ($params as $key => $value) {
                $data[$key] = $value;
            }

            if ($options->isNoTrace()) {
                $headers['X-No-Trace'] = 'true';
            }
        }

        $jobClass = $this->jobClass;
        return $jobClass::fromResponse($this->client->post($this->basePath . $route, $data, null, $headers));
    }
}
