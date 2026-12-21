<?php
namespace App\Models\Admin\Incident\Fishbone;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\TrashScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
class Incident_Fishbone_Analysis extends Model
{
    use  HasFactory;
    protected $table = FISHBONE;
    protected $primaryKey = 'fishboan_id';
    protected $fillable = [

    'incident_id',
    'rca_analysis',
    'upload_path',

    'people1','people2','people3','people4',
    'people5','people6','people7','people8',

    'procedure1','procedure2','procedure3','procedure4',
    'procedure5','procedure6','procedure7','procedure8',

    'machine1','machine2','machine3','machine4',
    'machine5','machine6','machine7','machine8',

    'environment1','environment2','environment3','environment4',
    'environment5','environment6','environment7','environment8',

    'material1','material2','material3','material4',
    'material5','material6','material7','material8',

    'method1','method2','method3','method4',
    'method5','method6','method7','method8',

    'why_multiple',
    'why1','why2','why3','why4','why5',

    'status',
    'trash',
    'created_by',
    'updated_by',
    'updated_at',
    'created_at',
    'user_role',
];
    protected $attributes = [
        'status' => '1',
        'trash' => 'NO',
    ];

  public function store(Request $request)
    {
        // dd($request->people1);
             $fishboan = $request->input('fishboan');
            //  dd($fishboan );
            //    dd( $fishboan ['people7'] );
        // $prefix = 'NOI-' . date('Y');
        // $notifyId = $this->generateUniqueNotifyId($prefix);
        $data = array(


            // People
            'people1' => $fishboan['people1'] ?? null,
            'people2' => $fishboan['people2'] ?? null,
            'people3' => $fishboan['people3'] ?? null,
            'people4' => $fishboan['people4'] ?? null,
            'people5' => $fishboan['people5'] ?? null,
            'people6' => $fishboan['people6'] ?? null,
            'people7' => $fishboan['people7'] ?? null,
            'people8' => $fishboan['people8'] ?? null,

            // Procedure
            'procedure1' => $fishboan['procedure1'] ?? null,
            'procedure2' => $fishboan['procedure2'] ?? null,
            'procedure3' => $fishboan['procedure3'] ?? null,
            'procedure4' => $fishboan['procedure4'] ?? null,
            'procedure5' => $fishboan['procedure5'] ?? null,
            'procedure6' => $fishboan['procedure6'] ?? null,
            'procedure7' => $fishboan['procedure7'] ?? null,
            'procedure8' => $fishboan['procedure8'] ?? null,

            // Machine
            'machine1' => $fishboan['machine1'] ?? null,
            'machine2' => $fishboan['machine2'] ?? null,
            'machine3' => $fishboan['machine3'] ?? null,
            'machine4' => $fishboan['machine4'] ?? null,
            'machine5' => $fishboan['machine5'] ?? null,
            'machine6' => $fishboan['machine6'] ?? null,
            'machine7' => $fishboan['machine7'] ?? null,
            'machine8' => $fishboan['machine8'] ?? null,

            // Environment
            'environment1' => $fishboan['environment1'] ?? null,
            'environment2' => $fishboan['environment2'] ?? null,
            'environment3' => $fishboan['environment3'] ?? null,
            'environment4' => $fishboan['environment4'] ?? null,
            'environment5' => $fishboan['environment5'] ?? null,
            'environment6' => $fishboan['environment6'] ?? null,
            'environment7' => $fishboan['environment7'] ?? null,
            'environment8' => $fishboan['environment8'] ?? null,

            // Material
            'material1' => $fishboan['material1'] ?? null,
            'material2' => $fishboan['material2'] ?? null,
            'material3' => $fishboan['material3'] ?? null,
            'material4' => $fishboan['material4'] ?? null,
            'material5' => $fishboan['material5'] ?? null,
            'material6' => $fishboan['material6'] ?? null,
            'material7' => $fishboan['material7'] ?? null,
            'material8' => $fishboan['material8'] ?? null,

            // Method
            'method1' => $fishboan['method1'] ?? null,
            'method2' => $fishboan['method2'] ?? null,
            'method3' => $fishboan['method3'] ?? null,
            'method4' => $fishboan['method4'] ?? null,
            'method5' => $fishboan['method5'] ?? null,
            'method6' => $fishboan['method6'] ?? null,
            'method7' => $fishboan['method7'] ?? null,
            'method8' => $fishboan['method8'] ?? null,
            'created_by' => Auth::id(),
        );
        return $this->create($data);

    }

    protected static function booted()
    {
        static::addGlobalScope(new TrashScope(FISHBONE));
    }
}
