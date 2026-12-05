<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Stores images straight into public/uploads so no storage:link is needed on shared hosting. */
class Upload
{
    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

    public static function store(UploadedFile $file): string
    {
        // guessExtension() is based on file contents, not the client supplied name.
        $name = Str::random(32).'.'.$file->guessExtension();
        $file->move(public_path('uploads'), $name);

        return 'uploads/'.$name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path('uploads/'.basename($path));
            if (is_file($full)) {
                unlink($full);
            }
        }
    }
}
