<?php

return [
    'ffmpeg_binary' => env('FFMPEG_BINARY', 'ffmpeg'),
    'ffprobe_binary' => env('FFPROBE_BINARY', 'ffprobe'),
    'processing_queue' => env('MEDIA_PROCESSING_QUEUE', 'videos'),
    'upload_max_bytes' => (int) env('VIDEO_UPLOAD_MAX_BYTES', 1073741824),
    'chunk_bytes' => (int) env('VIDEO_UPLOAD_CHUNK_BYTES', 10485760),
];
