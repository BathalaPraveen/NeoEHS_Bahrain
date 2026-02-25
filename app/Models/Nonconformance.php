<?php

namespace App\Models;

use App\Scopes\TrashScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Nonconformance extends Model
{
    use  HasFactory;

    protected $table = 'non_conformance_table';
    protected $primaryKey = 'id';

    protected $fillable = [
        'non_conformance',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'

    ];

    protected $attributes = [
        'status' => 1,
        'trash' => 'NO',
    ];


    public function getnonconformanceName()
    {
        $data = $this->select('id', 'non_conformance')->where('status', '1')->get();

        return $data;
    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('non_conformance_table'));
    }
}
