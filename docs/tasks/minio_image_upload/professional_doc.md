# Professional Documentation: Project Image Storage Migration

## Summary
This document provides an overview of the recent migration of project images to MinIO storage.

## Introduction
To improve the scalability and reliability of our application's file storage, we have transitioned the storage of project images from the local server to a dedicated MinIO storage bucket.

## Task Description
The goal was to change the destination of project images uploaded through the project details interface. Instead of saving these images on the local filesystem, they are now uploaded to a locally hosted MinIO bucket (using Laravel Sail). The image retrieval process was also updated to generate secure URLs directly from MinIO.

## Usage Examples
Users interact with the system exactly as before:
1. Open a Project Details modal.
2. Under the "Imagens" section, click to add a new image.
3. The image is seamlessly uploaded to MinIO.
4. The application automatically fetches the image from MinIO to display it on the interface.

## References
- Internal Ticket / Task Request: MinIO Integration for Project Details Modal.
