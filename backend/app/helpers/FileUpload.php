<?php
class FileUpload {
    public function upload() {
        $target_dir = "./photos/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (!isset($_FILES["photo"]) || $_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
            return null;
        }

        $check = getimagesize($_FILES["photo"]["tmp_name"]);
        if ($check === false) {
            return null;
        }

        if ($_FILES["photo"]["size"] > 5000000) {
            return null;
        }

        $extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
        if (!in_array($extension, $allowed, true)) {
            return null;
        }

        $filename = strval(floor(microtime(true) * 1000)) . "." . $extension;
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            return "photos/" . $filename;
        }

        return null;
    }
}