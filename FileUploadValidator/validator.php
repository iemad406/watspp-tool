<?php

class FileValidator{

       private array $file;

        public function __construct(array $file){
            $this->file=$file;
        }

        public function isUploaded():bool{

             if(isset($this->file)){
                return true;
             }

             return false;
        }

        public function checkFailure():bool{
            
            if($this->file['error'] !== UPLOAD_ERR_OK){
                return true;
            }
            
            return false;
        }
}

?>