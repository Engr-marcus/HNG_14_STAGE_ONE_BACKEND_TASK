<?php

namespace App\Infrastructure\External;

class AgifyClient
{
    public function get(string $name): array
    {
        return json_decode(
            file_get_contents("https://api.agify.io?name={$name}"),
            true
        );
    }
}
