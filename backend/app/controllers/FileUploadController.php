<?php
require_once('./app/helpers/FileUpload.php');

class FileUploadController {
    private $fileUpload;

    public function __construct() {
        $this->fileUpload = new FileUpload();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $target_file = $this->fileUpload->upload();
            if ($target_file) {
                http_response_code(201);
                echo json_encode(['status' => 'success', 'path' => $target_file], JSON_UNESCAPED_UNICODE);
            } else {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Upload failed'], JSON_UNESCAPED_UNICODE);
            }
        } else {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        }
    }
}