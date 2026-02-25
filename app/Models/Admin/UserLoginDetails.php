<?php

namespace App\Models\Admin;

use Exception;
use App\Scopes\TrashScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserLoginDetails extends Model
{
    use  HasFactory;


    protected $table = 'user_login_details';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'session_id',
        'ip_address',
        'device',
        'browser',
        'platform',
        'created_by',
        'created_at',
        'status',
        'trash'
    ];


    public function list()
    {
        $request = request();
        $search = '';
    
        $query = $this->select('user_login_details.*', 'users.name')
            ->leftJoin('users', 'user_login_details.user_id', '=', 'users.id');
    
        if ($request->search['value'] != null || $request->search['value'] != '') {
            $search = $request->search['value'];
    
            $query->where(function ($query) use ($search) {
                $query->orWhere('session_id', 'LIKE', '%' . $search . '%')
                    ->orWhere('ip_address', 'LIKE', '%' . $search . '%')
                    ->orWhere('platform', 'LIKE', '%' . $search . '%')
                    ->orWhere('device', 'LIKE', '%' . $search . '%')
                    ->orWhere('users.name', 'LIKE', '%' . $search . '%');
            });
        }

        if(!CheckUserRole(ROLE_SUPERADMIN)){
            $query->orWhere('user_id', Auth::id());
        }
    
        return $query; 
    }
    

    public function exportdata()
    {

        try {
            $request = request();
            $search = '';


            $query = $this->select('user_login_details.*', 'users.name')
                ->leftJoin('users', 'user_login_details.user_id', '=', 'users.id');

            if ($request->search != null || $request->search != '') {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->orWhere('session_id', 'LIKE', '%' . $search . '%')
                        ->orWhere('ip_address', 'LIKE', '%' . $search . '%')
                        ->orWhere('platform', 'LIKE', '%' . $search . '%')
                        ->orWhere('device', 'LIKE', '%' . $search . '%')
                        ->orWhere('users.name', 'LIKE', '%' . $search . '%');
                });
            }

            $query = $query->orderBy('created_at', 'Desc');


            return  $query->get();
        } catch (Exception $ex) {
            report($ex);
            return [];
        }
    }



    protected static function booted()
    {
        static::addGlobalScope(new TrashScope('user_login_details'));
    }
}
