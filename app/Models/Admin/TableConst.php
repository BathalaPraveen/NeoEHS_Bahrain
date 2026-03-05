<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Scopes\TrashScope;
class TableConst extends Model
{
    use  HasFactory;


    protected $table = TABL_CANST;
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'value',
        'created_at',
        'updated_at'
    ];


}
