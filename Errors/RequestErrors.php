<?php
class RequestErrorResponse
{
    public static function send(string $message, int $statusCode): void
    {
         http_response_code($statusCode);
         echo json_encode(['message' => $message]);
         exit;
    }
}

?>