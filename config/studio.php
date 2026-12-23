<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Media disks
    |--------------------------------------------------------------------------
    |
    | Variants are written to the public disk (local, S3 or R2). Original
    | photographs stay on the originals disk, which defaults to private local
    | storage. Set MEDIA_DISK=r2 to serve variants from Cloudflare R2.
    |
    */

    'media_disk' => env('MEDIA_DISK', 'public'),

    'originals_disk' => env('MEDIA_ORIGINALS_DISK', 'local'),

    'category_disk' => env('CATEGORY_MEDIA_DISK', 'public'),

    'category_originals_disk' => env('CATEGORY_ORIGINALS_DISK', 'local'),

    'process_async' => (bool) env('MEDIA_PROCESS_ASYNC', false),

    'max_upload_kb' => (int) env('MEDIA_MAX_UPLOAD_KB', 20480),

    'image_widths' => [400, 800, 1200, 1920],

    'image_max' => 1920,

    'webp_quality' => 78,

    'jpeg_quality' => 86,

    'gallery_per_page' => 12,

    'enquiry_min_seconds' => 2,

];
