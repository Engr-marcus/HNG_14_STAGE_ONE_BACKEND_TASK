<?php

namespace App\Infrastructure\External;

class NationalizeClient
{
    public function get(string $name): array
    {
        return json_decode(
            file_get_contents("https://api.nationalize.io?name={$name}"),
            true
        );
    }
}
