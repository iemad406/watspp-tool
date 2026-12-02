<?php

class Directories{
      
      private string $basePath;

      public function  __construct(string $basePath){
              
             $this->basePath=$basePath;
      }

      public function createTheDirectory():void{
         
                mkdir($this->basePath);
      }

      public function checkInDirectory():bool{

             return is_dir($this->basePath);
      }
}

?>