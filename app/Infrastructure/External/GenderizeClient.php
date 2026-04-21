<?php

namespace App\Infrastructure\External;

class GenderizeClient
{
    public function get(string $name): array
    {
        return json_decode(
            file_get_contents("https://api.genderize.io?name={$name}"),
            true
        );
    }
}
