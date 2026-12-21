<?php

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Video transcript translation example for the Lara PHP SDK
 *
 * This example demonstrates:
 * - Uploading an MP4 video for transcript translation
 * - Polling the job status
 * - Retrieving the translated transcript
 * - Downloading the translated subtitles as VTT
 */

use Lara\LaraCredentials;
use Lara\Translator;
use Lara\LaraException;
use Lara\AudioStatus;
use Lara\AudioTranscriptOptions;
use Lara\SubtitleDownloadOptions;


function main() {
    // All examples use environment variables for credentials:
    // export LARA_ACCESS_KEY_ID="your-access-key-id"
    // export LARA_ACCESS_KEY_SECRET="your-access-key-secret"

    // Set your credentials here
    $accessKeyId = getenv('LARA_ACCESS_KEY_ID');
    $accessKeySecret = getenv('LARA_ACCESS_KEY_SECRET');

    $credentials = new LaraCredentials($accessKeyId, $accessKeySecret);
    $lara = new Translator($credentials);

    // Replace with your actual video file path
    $sampleFilePath = __DIR__ . '/sample_video.mp4';  // Create this file with your content

    if (!file_exists($sampleFilePath)) {
        echo "Please create a sample video file at: $sampleFilePath\n";
        echo "Add some sample video content to transcribe.\n\n";
        return;
    }

    $sourceLang = "en-US";
    $targetLang = "de-DE";

    echo "=== Video Transcript Translation ===\n";

    try {
        // Upload video
        echo "Step 1: Uploading video...\n";
        $uploadOptions = new AudioTranscriptOptions();
        // $uploadOptions->setAdaptTo(["mem_1A2b3C4d5E6f7G8h9I0jKl"]);  // Uncomment and replace with actual memory IDs if needed
        // $uploadOptions->setGlossaries(["gls_1A2b3C4d5E6f7G8h9I0jKl"]);  // Uncomment and replace with actual glossary IDs if needed

        $video = $lara->video->uploadForTranscription($sampleFilePath, $sourceLang, $targetLang, $uploadOptions);
        echo "Video uploaded with ID: " . $video->getId() . "\n";
        echo "Initial status: " . $video->getStatus() . "\n";

        // Poll status
        echo "\nStep 2: Waiting for the transcript to be translated...\n";
        $maxWaitTime = 900; // 15 minutes
        $startTime = time();
        while ($video->getStatus() !== AudioStatus::TRANSLATED && $video->getStatus() !== AudioStatus::ERROR) {
            if (time() - $startTime >= $maxWaitTime) {
                echo "Timed out waiting for the transcript translation\n";
                return;
            }

            sleep(2);

            $video = $lara->video->status($video->getId());
            echo "Current status: " . $video->getStatus() . "\n";
        }

        if ($video->getStatus() === AudioStatus::ERROR) {
            echo "Transcript translation failed: " . $video->getErrorReason() . "\n";
            return;
        }

        // Retrieve the translated transcript
        echo "\nStep 3: Retrieving the translated transcript...\n";
        $result = $lara->video->getTranslatedTranscript($video->getId());

        echo "Text: " . $result->getText() . "\n";
        echo "Translation: " . $result->getTranslation() . "\n";
        foreach ($result->getSegments() as $segment) {
            echo "[" . $segment->getStart() . " - " . $segment->getEnd() . "] " . $segment->getTranslation() . "\n";
        }

        // Download the translated subtitles ("srt" or "vtt")
        echo "\nStep 4: Downloading subtitles...\n";
        $downloadOptions = new SubtitleDownloadOptions();
        $downloadOptions->setOutputFormat('vtt');
        $fileStream = $lara->video->download($video->getId(), $downloadOptions);

        // Save subtitles - replace with your desired output path
        $outputPath = __DIR__ . '/sample_video_translated.vtt';
        $outputFile = @fopen($outputPath, 'wb');
        $saved = false;
        try {
            if ($outputFile === false) {
                throw new RuntimeException("Cannot open " . basename($outputPath) . " for writing");
            }
            while (!feof($fileStream)) {
                $chunk = fread($fileStream, 8192);
                if ($chunk === false) {
                    throw new RuntimeException("Failed to read the subtitles");
                }
                if (fwrite($outputFile, $chunk) !== strlen($chunk)) {
                    throw new RuntimeException("Failed to write " . basename($outputPath));
                }
            }
            $saved = true;
        } finally {
            if ($outputFile !== false) {
                fclose($outputFile);
                // Don't leave a truncated file behind
                if (!$saved) {
                    @unlink($outputPath);
                }
            }
            fclose($fileStream);
        }

        echo "Subtitles saved to: " . basename($outputPath) . "\n";
    } catch (LaraException $e) {
        echo "Error in video transcript translation: " . $e->getMessage() . "\n";
    } catch (RuntimeException $e) {
        echo "Error saving subtitles: " . $e->getMessage() . "\n";
    }
}

main();
