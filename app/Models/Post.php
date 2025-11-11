<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika nama tabel tidak mengikuti konvensi jamak Laravel)
    protected $table = 'posts';

    // Kolom yang boleh diisi secara mass-assignment
    protected $fillable = ['judul', 'slug', 'content', 'author', 'tanggal', 'category_id', 'image', 'user_id'];

    /**
     * Ambil semua data postingan.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAllPosts()
    {
        return self::all();
    }

    /**
     * Cari postingan berdasarkan slug.
     *
     * @param string $slug
     * @return \App\Models\Post|null
     */
    public static function getBySlug($slug)
    {
        return self::where('slug', $slug)->first();
    }

    /**
     * Cari postingan berdasarkan ID.
     *
     * @param int $id
     * @return \App\Models\Post|null
     */
    public static function getById($id)
    {
        return self::find($id);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


}
