<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ProductImage extends Model
{
    protected $fillable = [
        'filename',
        'mime_type',
        'data',
    ];

    protected $hidden = ['data'];

    /**
     * Simpan file upload ke database dan kembalikan path yang disimpan di kolom products.image.
     */
    public static function storeUpload(UploadedFile $file): string
    {
        $filename = Str::random(40).'.'.$file->extension();
        self::create([
            'filename' => $filename,
            'mime_type' => $file->getMimeType(),
            'data' => base64_encode($file->getContent()),
        ]);

        return 'uploads/products/'.$filename;
    }
}
