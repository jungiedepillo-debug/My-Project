<?php

namespace src\Utilities;

class JsonStorage
{
    private string $file;

    public function __construct(string $file)
    {
        $this->file=$file;

        if(!file_exists($file)){
            file_put_contents($file,json_encode([]));
        }
    }

    public function read(): array
    {
        $data = file_get_contents($this->file);

        return json_decode($data, true) ?: [];
    }

    public function write(array $data):void
    {
        file_put_contents(
            $this->file,
            json_encode($data,JSON_PRETTY_PRINT)
        );
    }
}