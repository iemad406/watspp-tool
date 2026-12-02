<?php

include_once __DIR__.'/../SaveFile/save.php';

class UploadFile_ implements SaveFile_{

    private string $targetDirectory,$tmpPath;

    public function  __construct(string $targetDirectory,string $tmpPath) {
        
              $this->targetDirectory=$targetDirectory;
              $this->tmpPath=$tmpPath;
    }

     public function save():bool{
          
           if(!move_uploaded_file($this->tmpPath,$this->targetDirectory)){
                      
                       return false;
           }

           return true;
     }
}

?>