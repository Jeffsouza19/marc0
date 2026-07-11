# Technical Documentation: MinIO Image Upload Integration

## Summary
This document outlines the technical implementation details for integrating MinIO (via the S3 driver) for image uploads within the project details modal.

## Introduction
The application required migrating from the local `public` disk to a MinIO bucket for storing project images. MinIO is an S3-compatible object storage server, which was already running locally using Laravel Sail.

## Task Description
The objective was to update the `ProjectDetailsModal` Livewire component and the `ProjectImage` Eloquent model to utilize the `s3` disk instead of the `public` disk. This ensures all uploaded project images are stored directly in the local MinIO bucket and retrieved securely.

## Implementation Details
1. **app/Livewire/Projects/ProjectDetailsModal.php**
   - Updated the `uploadImage` method to use `$image->store('project-images', 's3')`.
   - Updated the `removeImage` method to use `Storage::disk('s3')->delete(...)`.
2. **app/Models/ProjectImage.php**
   - Updated the `getUrlAttribute` method to use `Storage::disk('s3')->temporaryUrl(...)` for retrieving secure and temporary URLs for the image.

## Usage Examples
Uploading an image programmatically:
```php
$path = $uploadedFile->store('project-images', 's3');
```
Retrieving an image URL:
```php
$url = Storage::disk('s3')->temporaryUrl($imagePath, now()->addMinutes(60));
```

## References
- Laravel File Storage Documentation: https://laravel.com/docs/11.x/filesystem
- MinIO Documentation: https://min.io/docs/minio/linux/index.html
