<?php

class Validation{
    private  const ERRORS = [
        'FILE_REQUIRED'          => 'Please select a file to upload.',
        'FILE_UPLOAD_FAILED'     => 'Failed to upload the file. Please try again.',
        'INVALID_FILE_EXTENSION' => 'Invalid file type. Allowed formats: CSV, XLSX, XLS.',
        'FILE_SIZE_EXCEEDED'     => 'The uploaded file exceeds the maximum allowed size.',
        'SAVE_FILE' => 'The uploaded file is not save'
    ];
    public static function validate(string $key):string{
            
             return self::ERRORS[$key];
    }
}
?>