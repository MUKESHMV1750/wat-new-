<?php
// api/upload.php
require_once '../includes/session.php';
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    generateResponse('error', 'Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    $allowedTypes = [
        'image/jpeg' => 'image', 
        'image/png' => 'image', 
        'image/gif' => 'image',
        'video/mp4' => 'video',
        'video/3gpp' => 'video',
        'application/pdf' => 'document',
        'application/msword' => 'document',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'document',
        'application/vnd.ms-excel' => 'document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'document',
        'application/vnd.ms-powerpoint' => 'document',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'document',
        'audio/mpeg' => 'audio',
        'audio/wav' => 'audio',
        'audio/mp3' => 'audio',
        'audio/webm' => 'audio',
        'audio/ogg' => 'audio',
        'audio/mp4' => 'audio'
    ];
    
    // Sometimes browsers send slightly different mimetype strings e.g. audio/webm;codecs=opus
    $fileType = explode(';', $file['type'])[0];
    
    if (array_key_exists($fileType, $allowedTypes)) {
        $fileName = time() . '_' . basename($file['name']);
        $targetFile = UPLOAD_DIR . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            generateResponse('success', 'File uploaded', [
                'url' => 'assets/uploads/' . $fileName,
                'type' => $allowedTypes[$file['type']],
                'original_name' => $file['name']
            ]);
        }
    }
    generateResponse('error', 'Upload failed or invalid file type');
}
