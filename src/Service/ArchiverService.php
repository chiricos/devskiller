<?php

namespace App\Service;

use App\Exception\InvalidArchiverException;
use App\Provider\ArchiverInterface;

class ArchiverService
{
    /**
     * @var ArchiverInterface[]
     */
    private $archivers = [];

    /**
     * @param ArchiverInterface $archiver
     */
    public function addArchiver(ArchiverInterface $archiver): void
    {
        $this->archivers[] = $archiver;
    }

    /**
     * @return ArchiverInterface[]
     */
    public function getArchivers()
    {
        return $this->archivers;
    }

    /**
     * @param string $filename
     *
     * @return string
     */
    public function compress(string $filename): string
    {
        $archiver = $this->getBestArchiver($this->getFileExtension($filename));
        $archiver->compress($filename);

        return $filename . ' compressed with ' . get_class($archiver);
    }

    /**
     * @param string $fileExtension
     *
     * @return ArchiverInterface
     */
    public function getBestArchiver(string $fileExtension): ArchiverInterface
    {
        $bestArchiver = null;
        $bestCompressionRate = -1;

        foreach ($this->archivers as $archiver) {
            $supportedExtensions = array_map(
                function ($supportedFile) {
                    return $supportedFile->extension;
                },
                $archiver->getSupportedFiles()
            );

            if (!in_array($fileExtension, $supportedExtensions, true)) {
                continue;
            }

            $compressionRate = $archiver->getCompressionRateByExtension($fileExtension);

            if ($compressionRate > $bestCompressionRate) {
                $bestCompressionRate = $compressionRate;
                $bestArchiver = $archiver;
            }
        }

        if ($bestArchiver === null) {
            throw new InvalidArchiverException(sprintf('No archiver found for extension "%s"', $fileExtension));
        }

        return $bestArchiver;
    }

    private function getFileExtension(string $filename): string
    {
        return pathinfo($filename, PATHINFO_EXTENSION);
    }

}