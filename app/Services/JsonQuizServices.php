<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class JsonQuizService
{
    protected string $base = 'quiz';

    public function read(string $file): array
    {
        if (!Storage::exists("$this->base/$file")) {
            return [];
        }
        return json_decode(Storage::get("$this->base/$file"), true) ?? [];
    }

    public function write(string $file, array $data): void
    {
        Storage::put("$this->base/$file", json_encode($data, JSON_PRETTY_PRINT));
    }
}
