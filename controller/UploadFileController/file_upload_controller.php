<?php
header('Content-Type: application/json');
include_once __DIR__."/../../Errors/RequestErrors.php";
include_once __DIR__."/../../Errors/Response.php";
include_once __DIR__."/../../FileUploadValidator/validator.php";
include_once __DIR__."/../../Errors/ValidationErrors.php";
include_once __DIR__."/../../CreateDirectories/directory.php";
include_once __DIR__."/../../UploadFile/upload_file.php";

class FileController{

      public static function isPostRequest():array{

               if($_SERVER['REQUEST_METHOD']==="POST"){

                        return [true,$_SERVER['REQUEST_METHOD']];
               }

               return [false,$_SERVER['REQUEST_METHOD']];
      }

      public function Main(){
           try{
             $res=$this->isPostRequest();
             if($res[0]){
                   $fv=new FileValidator($_FILES['file']);
                   if($fv->isUploaded()){
                          if($fv->checkFailure()){
                                $message=Validation::validate("FILE_UPLOAD_FAILED");
                                ErrorResponse::response_error($message);
                          }else{
                              $basePath="../../upload";
                              $dir_=new Directories($basePath);
                              if($dir_->checkInDirectory()){
                                   $targetPath=$basePath."/".basename($_FILES['file']['name']); 
                                   $uf=new UploadFile_($targetPath,$_FILES['file']['tmp_name']);
                                   if($uf->save()){
                                       echo json_encode(['message'=>"The file is uploades & save","path"=>$targetPath]);
                                   }else{
                                       $message=Validation::validate("SAVE_FILE");
                                       ErrorResponse::response_error($message);
                                   }      
                              }else{
                                   
                                    $dir_->createTheDirectory();
                                    $targetPath=$basePath."/".basename($_FILES['file']['name']); 
                                   $uf=new UploadFile_($targetPath,$_FILES['file']['tmp_name']);
                                   if($uf->save()){
                                       echo json_encode(['message'=>"The file is uploades & save","path"=>$targetPath]);
                                   }else{
                                       $message=Validation::validate("SAVE_FILE");
                                       ErrorResponse::response_error($message);
                                   }
                              }
                          }
                   }else{
                        $message=Validation::validate("FILE_REQUIRED");
                        ErrorResponse::response_error($message);
                   }
             } else{
                  $type=$res[1];
                  RequestErrorResponse::send("The method {$type} is not allowed",405);
             }
           }catch(Exception $e){
                  ErrorResponse::response_error($e->getMessage());
           }
      }
}

$fc=new FileController();
$fc->Main();
?>