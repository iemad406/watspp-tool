<?php
class ErrorResponse{

    public static function response_error($message):void{

           echo json_encode(['message' => $message]);
           exit;
    }
}

?>