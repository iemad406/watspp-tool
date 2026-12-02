<?php

include_once __DIR__ . "/../ReadFile/readFile.php";

class ReadCSVFile_ implements ReadFile_ {

    public  function read_file(string $path): array {

        $file = fopen($path, 'r');

        if ($file !== false) {

            $headers = fgetcsv($file);

            if ($headers === false) {
                fclose($file);
                return ["Empty CSV file", []];
            }

            $columns = [];

            foreach ($headers as $header) {
                $columns[] = trim($header);
            }

            fclose($file);

            return ["OK", $columns];

        } else {
            return ["There is an issue", []];
        }
    }
}


?>