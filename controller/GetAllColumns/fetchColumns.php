<?php

header("Content-Type:application/json");
include_once __DIR__."/../../Errors/RequestErrors.php";
include_once __DIR__."/../../Errors/Response.php";
include_once __DIR__."/../../api/read_csv.php";

class FetchColumnsController{
        
         public static function checkOnContentType(string $contentType){

                if (stripos($contentType, 'application/json') === false){
                        return false;
                }

                return true;
         }

          public static function isPostRequest():array{

               if($_SERVER['REQUEST_METHOD']==="POST"){

                        return [true,$_SERVER['REQUEST_METHOD']];
               }

               return [false,$_SERVER['REQUEST_METHOD']];
      }
      
}

$res=FetchColumnsController::isPostRequest();
if(!$res[0]){
     $type=$res[1];
    RequestErrorResponse::send("The method {$type} is not allowed",405);
}else{
       
    if(FetchColumnsController::checkOnContentType($_SERVER['CONTENT_TYPE'])){
            try{
                   $rowData=file_get_contents("php://input");
                   $data=json_decode($rowData,true);
                   $path=$data['path'];
                   $fullPath=__DIR__."/{$path}";
                   $rCSV=new ReadCSVFile_();
                   $cols=$rCSV->read_file($fullPath); 
                   echo json_encode(['message'=>"OK","cols"=>$cols[1]]);
            }catch(Exception $e){
                ErrorResponse::response_error($e->getMessage());
            }
    }else{
        RequestErrorResponse::send('Client must accept application/json',406);
    }
}
?>
