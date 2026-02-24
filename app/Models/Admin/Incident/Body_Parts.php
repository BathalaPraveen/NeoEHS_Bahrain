<?php
namespace App\Models\Admin\Incident;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;


class Body_Parts extends Model
{
    use  HasFactory;
    protected $table = BODY_PARTS;
    protected $primaryKey = 'id';
    protected $fillable = [
        'part_key',
        'part_name',
        'status',
        'trash',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];
    public function getAllBodyParts()
    {
        $bodyParts = $this->where('status', 1)
            ->where('trash', 'NO')
            ->orderBy('part_name', 'asc')
            ->get();
        return $bodyParts;
    }

}
