# End-to-End Test: Project Image MinIO Upload

## Objective
Verify that project images can be successfully uploaded to, retrieved from, and deleted from the MinIO bucket via the Project Details Modal.

## Prerequisites
1. Laravel Sail must be running (`./vendor/bin/sail up -d`).
2. The MinIO container must be active and the `s3` disk configured in the `.env` file (e.g., `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_ENDPOINT`).

## Step-by-Step Guide

### Step 1: Open the Project Details Modal
1. Log into the application.
2. Navigate to the Projects section.
3. Click on an existing project to open its details modal.

### Step 2: Upload an Image
1. Scroll down to the "Imagens" (Images) section within the modal.
2. Click the file input field and select a valid image file (e.g., `.jpg`, `.png`).
3. Click the "Enviar" (Send) button.
4. **Expected Result**: The image should upload successfully, and a preview of the image should appear in the image grid.

### Step 3: Verify Storage in MinIO
1. Open the MinIO console in your browser (usually `http://localhost:8900`).
2. Log in using your Sail MinIO credentials.
3. Navigate to the bucket defined in your `.env` file (e.g., `local`).
4. Open the `project-images` folder.
5. **Expected Result**: The newly uploaded image file should be present in the bucket.

### Step 4: Verify Image Rendering
1. Go back to the application.
2. Reload the page or reopen the project details modal.
3. **Expected Result**: The uploaded image should load correctly. The image URL should be a temporary S3/MinIO URL.

### Step 5: Delete the Image
1. Hover over the uploaded image in the project details modal.
2. Click the red trash icon (delete button).
3. **Expected Result**: The image should disappear from the grid.

### Step 6: Verify Deletion in MinIO
1. Go back to the MinIO console in your browser.
2. Refresh the `project-images` folder in your bucket.
3. **Expected Result**: The deleted image file should no longer be present.
