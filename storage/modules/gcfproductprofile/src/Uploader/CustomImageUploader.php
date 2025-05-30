<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Uploader;

use PrestaShop\PrestaShop\Core\Image\Uploader\Exception\UploadedImageConstraintException;
use PrestaShop\PrestaShop\Core\Image\Uploader\Exception\ImageUploadException;
use PrestaShop\PrestaShop\Core\Image\Uploader\Exception\MemoryLimitException;
use PrestaShop\PrestaShop\Core\Image\Uploader\ImageUploaderInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class CustomImageUploader implements ImageUploaderInterface
{
    public const IMAGE_PATH = 'gcfproductprofile/views/images/';

    protected string $group = "";

    public function setGroup(string $group) {
        $this->group = $group;
        return $this;
    }

    /**
     * @param $entityId
     * @param UploadedFile $image
     * @return void
     * @throws ImageUploadException
     * @throws MemoryLimitException
     * @throws UploadedImageConstraintException
     */
    public function upload($objectId, UploadedFile $image)
    {
        $this->checkImageIsAllowedForUpload($image);
        $tempImageName = $this->createTemporaryImage($image);

        $this->deleteOldImage($objectId);
        $destination = _PS_MODULE_DIR_ . self::IMAGE_PATH . ($this->group ? $this->group . '/' : '') . $objectId.'.jpg';

        $dir = dirname($destination);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }


        $cacheImage = 'gcfproductprofile' . $objectId . '.jpg';
        if (file_exists(_PS_TMP_IMG_DIR_ . $cacheImage)) {
            @unlink(_PS_TMP_IMG_DIR_ . $cacheImage);
        }

        $this->uploadFromTemp($tempImageName, $destination);
    }

    /**
     * @param $objectId
     * @return void
     */
    private function deleteOldImage($objectId)
    {
        $destination = _PS_MODULE_DIR_ . self::IMAGE_PATH . $objectId.'.jpg';

        if (file_exists($destination)) {
            unlink($destination);
        }
    }

    /**
     * @param UploadedFile $image
     * @return string
     * @throws ImageUploadException
     */
    protected function createTemporaryImage(UploadedFile $image)
    {
        $temporaryImageName = tempnam(_PS_TMP_IMG_DIR_, 'PS');

        if (!$temporaryImageName || !move_uploaded_file($image->getPathname(), $temporaryImageName)) {
            throw new ImageUploadException('Failed to create temporary image file');
        }

        return $temporaryImageName;
    }

    /**
     * @param $temporaryImageName
     * @param $destination
     * @return void
     * @throws ImageUploadException
     * @throws MemoryLimitException
     */
    protected function uploadFromTemp($temporaryImageName, $destination)
    {
        if (!\ImageManager::checkImageMemoryLimit($temporaryImageName)) {
            throw new MemoryLimitException('Cannot upload image due to memory restrictions');
        }

        if (!\ImageManager::resize($temporaryImageName, $destination)) {
            throw new ImageUploadException('An error occurred while uploading the image. Check your directory permissions.');
        }

        unlink($temporaryImageName);
    }


    /**
     * @param UploadedFile $image
     * @return void
     * @throws UploadedImageConstraintException
     */
    protected function checkImageIsAllowedForUpload(UploadedFile $image)
    {
        $maxFileSize = \Tools::getMaxUploadSize();
        if ($maxFileSize > 0 && $image->getSize() > $maxFileSize) {
            throw new UploadedImageConstraintException(sprintf('Max file size allowed is "%s" bytes. Uploaded image size is "%s".', $maxFileSize, $image->getSize()), UploadedImageConstraintException::EXCEEDED_SIZE);
        }
        if (!\ImageManager::isRealImage($image->getPathname(), $image->getClientMimeType())
            || !\ImageManager::isCorrectImageFileExt($image->getClientOriginalName())
            || preg_match('/\%00/', $image->getClientOriginalName()) // prevent null byte injection
        ) {
            throw new UploadedImageConstraintException(sprintf('Image format "%s", not recognized, allowed formats are: .gif, .jpg, .png', $image->getClientOriginalExtension()), UploadedImageConstraintException::UNRECOGNIZED_FORMAT);
        }
    }
}