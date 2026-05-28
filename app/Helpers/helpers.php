<?php

use App\Models\Admin\Audit\AuditeeForm;
use App\Models\Admin\Audit\AuditNCR;
use App\Models\Admin\Audit\AuditNCROFIType;
use App\Models\Admin\Audit\AuditOFIType;
use App\Models\Admin\Audit\AuditPlan;
use App\Models\Admin\EmployeeFieldValue;
use App\Models\Admin\HomePageImages;
use App\Models\Admin\IncidentManagement\master\OperationalIncident;
use App\Models\Admin\InspectionManagement\Master\Checklist;
use App\Models\Admin\InspectionManagement\Master\CheckListSubType;
use App\Models\Admin\InspectionManagement\Master\ChecklistSubTypeDataMaster;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use App\Models\Admin\LegalRegister\LegalregisterStatusLog;
use App\Models\Admin\LegalRegister\legalRegisterUploads;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\FcmToken;
use App\Models\LeftMenu;
use App\Models\UserRole;
use App\Models\Notification;
use App\Models\UploadLogType;
use App\Models\UserPermission;


use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\File;
use App\Models\Admin\LoginPageImages;
use App\Models\Admin\Master\BusinessUnitManagement;
use App\Models\Admin\Master\Department;
use App\Models\Admin\Master\Line;
use Dotenv\Parser\Lines;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\WebPushConfig;




if (!function_exists('get_encryptVal')) {

    function get_encryptVal($id)
    {

        return strtr(base64_encode($id), '+/=', '-_,');
    }
}

if (!function_exists('get_decryptVal')) {

    function get_decryptVal($id)
    {
        return base64_decode(strtr($id, '-_,', '+/='));
    }
}

if (!function_exists('DBdateformat')) {

    function DBdateformat($date)
    {

        return date('Y-m-d', strtotime($date));
    }
}

if (!function_exists('DBdatetimeformat')) {

    function DBdatetimeformat($date)
    {

        return date('Y-m-d H:i:s', strtotime($date));
    }
}

if (!function_exists('Displaydateformat')) {

    function Displaydateformat($date)
    {
        if ($date != null) {
            return date('d-m-Y', strtotime($date));
        } else {
            return '';
        }
    }
}


if (!function_exists('Displaytimeformat')) {

    function Displaytimeformat($date)
    {

        return date('H:i A', strtotime($date));
    }
}

if (!function_exists('datastringreplace')) {

    function datastringreplace($date)
    {

        return str_replace("/", "-", $date);
    }
}

if (!function_exists('Displaydatetimeformat')) {

    function Displaydatetimeformat($date)
    {
        if ($date != null) {
            return date('d-m-Y H:i:s', strtotime($date));
        } else {
            return '';
        }
    }
}

if (!function_exists('todaydate')) {

    function todaydate()
    {

        return date('d-m-Y');
    }
}

if (!function_exists('currenttime')) {

    function currenttime()
    {

        return date('H:i A');
    }
}

if (!function_exists('todayDbdate')) {

    function todayDbdate()
    {

        return date('Y-m-d');
    }
}

if (!function_exists('todaydatetime')) {

    function todaydatetime()
    {

        return date('d-m-Y H:i:s');
    }
}

if (!function_exists('todayDBdatetime')) {

    function todayDBdatetime()
    {

        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('monthyear')) {

    function monthyear()
    {

        return date('F,Y');
    }
}

if (!function_exists('currentyear')) {

    function currentyear()
    {

        return date('Y');
    }
}

if (!function_exists('print_array')) {

    function print_array($data, $exit = true)
    {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
        if ($exit)
            exit;
    }
}

if (!function_exists('parseData')) {

    function parseData($results = array(), $postval = '', $retunval = '')
    {
        $results = (is_array($results) && $results != FALSE) ? (object) $results : $results;
        return ($results != FALSE && isset($results->$postval) && ($results->$postval != '')) ? $results->$postval : $retunval;
    }
}

if (!function_exists('userDetails')) {

    function userDetails()
    {

        $request = request();
        $input['useragent'] = $request->server('HTTP_USER_AGENT');
        $input['ip'] = $request->ip();
        return ($input);
    }
}

if (!function_exists('insertUserLog')) {

    function insertUserLog($event = '', $custom_msg = '')
    {
        $request = request();

        if (Auth::check()) {
            $input['user_id'] = Auth::id();
        }

        $input['params'] = json_encode($request->all());
        $input['user_agent'] = $request->server('HTTP_USER_AGENT');
        $input['user_ip'] = $request->ip();
        $input['request_type'] = $request->method();
        $input['page_url'] = $request->fullUrl();
        $input['user_event'] = $event;
        $input['custom_msg'] = $custom_msg;

        if ($request->ajax()) {
            $input['is_ajax'] = 'YES';
        }

        DB::table('template_user_page_visit')->insert($input);

        return true;
    }
}

if (!function_exists('string_to_array')) {

    function string_to_array($string, $separate = ',')
    {
        // ✅ Handle null / empty safely
        if (empty($string) || !is_string($string)) {
            return [];
        }

        return array_map('trim', explode($separate, $string));
    }
}


if (!function_exists('array_to_string')) {

    function array_to_string($array, $separate = ',')
    {

        return implode($separate, $array);
    }
}

if (!function_exists('merge_two_array')) {

    function merge_two_array($array1, $array2)
    {

        return $array = array_values(array_unique(array_merge($array1, $array2)));
    }
}

if (!function_exists('arrayEncrypt')) {

    function arrayEncrypt($arrayVal)
    {
        return array_map("encryptId", $arrayVal);
    }
}

if (!function_exists('arrayDecrypt')) {

    function arrayDecrypt($arrayVal)
    {
        if (count($arrayVal) > 0) {
            return array_map("decryptId", $arrayVal);
        } else {
            return [];
        }
    }
}

function NestedarrayDecrypt($arrayVal)
{
    $decrypted = [];

    foreach ($arrayVal as $key => $value) {
        if (is_array($value)) {
            $decrypted[$key] = arrayDecrypt($value); // handle nested array
        } elseif (!is_null($value)) {
            $decrypted[$key] = decryptId($value);
        } else {
            $decrypted[$key] = null;
        }
    }

    return $decrypted;
}


if (!function_exists('admin_url')) {

    function admin_url($value = "")
    {
        return config('constants.ADMIN_URL') . $value;
    }
}

if (!function_exists('priceRound')) {

    function priceRound($amount)
    {

        return round($amount);
        if (is_float($amount)) {
            return round($amount);
        } else {
            return $amount;
        }
    }
}

if (!function_exists('get_constant')) {

    function get_constant($value)
    {

        return config('constants.' . $value);
    }
}

if (!function_exists('getConstant')) {

    function getConstant($value)
    {

        $user = DB::table(TABL_CANST)->select('value')->where('name', $value)->first();

        if ($user == null) {
            return '';
        } else {
            return $user->value;
        }
    }
}

if (!function_exists('encryptId')) {

    function encryptId($value)
    {

        $action = 'encrypt';
        $string = $value;
        $output = false;
        $encrypt_method = "AES-256-CBC";

        $secret_key = 'P(0p!e@e$k';
        $secret_iv = 'Peop!eDe$k';

        // hash
        $key = hash('sha256', $secret_key);

        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'encrypt') {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if ($action == 'decrypt') {

            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }

        return $output;
    }
}

if (!function_exists('decryptId')) {

    function decryptId($encrypted)
    {

        $action = 'decrypt';
        $string = $encrypted;
        $output = false;
        $encrypt_method = "AES-256-CBC";

        $secret_key = 'P(0p!e@e$k';
        $secret_iv = 'Peop!eDe$k';

        // hash
        $key = hash('sha256', $secret_key);

        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        if ($action == 'encrypt') {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if ($action == 'decrypt') {
            $output = $string;

            try {
                $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
                if ($output  == false) {
                    $output = $string;
                }
            } catch (Exception $ex) {
                $output = $string;
            }
        }

        return $output;
    }
}

if (!function_exists('getUsername')) {

    function getUsername($userid)
    {

        $user = DB::table('users')->select('name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->name;
        }
    }
}

if (!function_exists('getUserId')) {

    function getUserId($userid)
    {

        $user = DB::table('users')->select('emp_id')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->emp_id;
        }
    }
}

if (!function_exists('getPositionname')) {

    function getPositionname($userid)
    {

        $position = DB::table('master_position')->select('position_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($position == null) {
            return '';
        } else {
            return $position->position_name;
        }
    }
}

if (!function_exists('getBusinessname')) {

    function getBusinessname($userid)
    {

        $business = DB::table('master_businees_unit_management')->select('businees_unit_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($business == null) {
            return '';
        } else {
            return $business->businees_unit_name;
        }
    }
}

if (!function_exists('getBusinessid')) {

    function getBusinessid($userid)
    {

        $businessid = DB::table('master_businees_unit_management')->select('businees_unit_auto_id')->where('id', $userid)->where('trash', 'NO')->first();

        if ($businessid == null) {
            return '';
        } else {
            return $businessid->businees_unit_auto_id;
        }
    }
}

if (!function_exists('getBusinessunitIdByName')) {

    function getBusinessunitIdByName($userid)
    {
        switch ($userid) {
            case 'Rapid Rail':
                $businessunitId = 1;
                break;
            case 'Rapid Bus':
                $businessunitId = 2;
                break;
            case 'PMB':
                $businessunitId = 3;
                break;
            default:
                $businessunitId = '';
        }
        return $businessunitId;
    }
}

if (!function_exists('getIncidentCategoryname')) {

    function getIncidentCategoryname($type_id)
    {

        $category_name = DB::table('incident_master_incident_category')->select('category_name')->where('id', $type_id)->where('trash', 'NO')->first();

        if ($category_name == null) {
            return '';
        } else {
            return $category_name->category_name;
        }
    }
}

if (!function_exists('getIncidentActTypename')) {

    function getIncidentActTypename($type_id)
    {

        $activity_type_name = DB::table('incident_master_incident_activity_type')->select('activity_type_name')->where('id', $type_id)->where('trash', 'NO')->first();

        if ($activity_type_name == null) {
            return '';
        } else {
            return $activity_type_name->activity_type_name;
        }
    }
}



if (!function_exists('getDepartmentname')) {

    function getDepartmentname($userid)
    {

        $department = DB::table('masters_department')->select('department_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($department == null) {
            return '';
        } else {
            return $department->department_name;
        }
    }
}
// if (!function_exists('getProjectname')) {

//     function getProjectname($userid)
//     {

//         $project = DB::table(PRO)->select('project_name')->where('id', $userid)->where('trash', 'NO')->first();

//         if ($project == null) {
//             return '';
//         } else {
//             return $project->project_name;
//         }
//     }
// }
if (!function_exists('getDesignationname')) {

    function getDesignationname($userid)
    {

        $designation = DB::table(DES)->select('designation_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($designation == null) {
            return '';
        } else {
            return $designation->designation_name;
        }
    }
}

if (!function_exists('getGroupname')) {

    function getGroupname($groupId)
    {

        $group = DB::table('master_employee_field_value')->select('field_value')->where('field_name_id', 6)->where('id', $groupId)->where('trash', 'NO')->first();

        if ($group == null) {
            return '';
        } else {
            return $group->field_value;
        }
    }
}
if (!function_exists('getDivisionname')) {

    function getDivisionname($divisionId)
    {

        $division = DB::table('master_division_management')->select('division_name')->where('id', $divisionId)->where('trash', 'NO')->first();

        if ($division == null) {
            return '';
        } else {
            return $division->division_name;
        }
    }
}
if (!function_exists('getSectionname')) {

    function getSectionname($sectionId)
    {

        $section = DB::table('master_employee_field_value')->select('field_value')->where('field_name_id', 7)->where('id', $sectionId)->where('trash', 'NO')->first();

        if ($section == null) {
            return '';
        } else {
            return $section->field_value;
        }
    }
}

if (!function_exists('getMachinerysuppliername')) {

    function getMachinerysuppliername($userid)
    {

        $department = DB::table(MACH_SUP_MAS)->select('company_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($department == null) {
            return '';
        } else {
            return $department->company_name;
        }
    }
}

if (!function_exists('getUnitname')) {

    function getUnitname($userid)
    {

        $unit_name = DB::table(UNT)->select('unit_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($unit_name == null) {
            return '';
        } else {
            return $unit_name->unit_name;
        }
    }
}
if (!function_exists('getProjectname')) {

    function getProjectname($id)
    {

        $project_name = DB::table(PRO)->select('project_name')->where('id', $id)->where('trash', 'NO')->first();

        if ($project_name == null) {
            return '';
        } else {
            return $project_name->project_name;
        }
    }
}

if (!function_exists('getDepartmentId')) {

    function getDepartmentId($userid)
    {

        $department = DB::table('masters_department')->select('*')->where('id', $userid)->where('trash', 'NO')->first();

        if ($department == null) {
            return '';
        } else {
            return $department->department_auto_id;
        }
    }
}

if (!function_exists('getLocationCategoryname')) {

    function getLocationCategoryname($userid)
    {

        $location_catergory = DB::table('master_location_category')->select('loc_category_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($location_catergory == null) {
            return '';
        } else {
            return $location_catergory->loc_category_name;
        }
    }
}

if (!function_exists('getEventTypename')) {

    function getEventTypename($userid)
    {

        $event_type = DB::table('incident_master_event_type')->select('event_type_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($event_type == null) {
            return '';
        } else {
            return $event_type->event_type_name;
        }
    }
}

if (!function_exists('getOtherFacilitiesname')) {

    function getOtherFacilitiesname($userid)
    {

        $other_facilities = DB::table('master_other_facilities')->select('other_facilities_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($other_facilities == null) {
            return '';
        } else {
            return $other_facilities->other_facilities_name;
        }
    }
}

function getDeptId($user_id)
{
    $dept = User::select('department')->where('id', $user_id)->first();

    if ($dept == null) {
        return '';
    } else {
        return $dept->department;
    }
}

function getDeptIds($user_ids)
{
    $user_ids_array = explode(',', $user_ids);

    $departments = User::select('department')
        ->whereIn('id', $user_ids_array)
        ->pluck('department')
        ->unique()
        ->filter()
        ->toArray();

    return $departments;
}

function getDepartments($department_ids)
{
    if (!is_array($department_ids)) {
        $department_ids = [$department_ids];
    }

    $departments = DB::table('masters_department')
        ->select('department_name')
        ->whereIn('id', $department_ids)
        ->pluck('department_name')
        ->unique()
        ->filter()
        ->toArray();

    return implode(', ', $departments);
}


if (!function_exists('getDivisionname')) {

    function getDivisionname($userid)
    {

        $division = DB::table('master_division_management')->select('division_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($division == null) {
            return '';
        } else {
            return $division->division_name;
        }
    }
}

if (!function_exists('getEmployeegroup')) {

    function getEmployeegroup($userid)
    {

        $group = DB::table('master_employee_field_value')->select('field_value')->where('id', $userid)->where('trash', 'NO')->first();

        if ($group == null) {
            return '';
        } else {
            return $group->field_value;
        }
    }
}

if (!function_exists('getEmployeeGroups')) {

    function getEmployeeGroups()
    {
        $groups = DB::table('master_employee_field_value')
            ->select('id', 'field_value')
            ->where('field_name_id', 1)
            ->where('trash', 'NO')
            ->get();

        return $groups;
    }
}

if (!function_exists('getEmployeeGroupName')) {

    function getEmployeeGroupName($groupId)
    {
        $group = DB::table('master_employee_field_value')
            ->select('field_value')
            ->where('id', $groupId)
            ->where('trash', 'NO')
            ->first();
        if ($group == null) {
            return '';
        } else {
            return $group->field_value;
        }
    }
}




if (!function_exists('getUseremail')) {

    function getUseremail($userid)
    {

        $user = DB::table('users')->select('email')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->email;
        }
    }
}

if (!function_exists('getYesNoStatus')) {

    function getYesNoStatus($value)
    {
        $status = "";
        if ($value == 0) {
            $status = "NO";
        } elseif ($value == 1) {
            $status = "YES";
        } else {
            $status = "YES";
        }

        return $status;
    }
}

if (!function_exists('getChecked')) {

    function getChecked($value)
    {
        $status = "";
        if ($value == 0) {
            $status = "";
        } elseif ($value == 1) {
            $status = "checked";
        } else {
            $status = "";
        }

        return $status;
    }
}

if (!function_exists('getCheckedVal')) {

    function getCheckedVal($value, $check)
    {
        $status = "";
        if ($value == $check) {
            $status = "checked";
        } else {
            $status = "";
        }

        return $status;
    }
}

if (!function_exists('getSelected')) {

    function getSelected($value, $check)
    {
        $status = "";
        if ($value != $check) {
            $status = "";
        } elseif ($value == $check) {
            $status = "selected";
        } else {
            $status = "";
        }

        return $status;
    }
}

if (!function_exists('getActive')) {

    function getActive($value)
    {
        $status = "";
        if ($value == 0) {
            $status = "";
        } elseif ($value == 1) {
            $status = "active";
        } else {
            $status = "";
        }

        return $status;
    }
}

if (!function_exists('getCustomValue')) {

    function getCustomValue($table, $column, $value)
    {

        $returnval = DB::table($table)->where('id', $value)->where('trash', 'NO')->first();

        if ($returnval != null)
            return $returnval->$column;
        else
            return '';
    }
}

if (!function_exists('getSingleArray')) {

    function getSingleArray($key, $array_val = [])
    {
        $return_array = array();
        foreach ($array_val as $array) {

            $return_array[] = $array->$key;
        }

        return $return_array;
    }
}

if (!function_exists('getSingleArray')) {
    function getMimetype($type)
    {

        switch ($type) {
            case "pdf":
                $mime = "application/pdf";
                break;
            case "csv":
                $mime = "text/csv";
                break;
            case "doc":
                $mime = "application/msword";
                break;
            case "docx":
                $mime = "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
                break;
            case "jpeg":
                $mime = "image/jpeg";
                break;
            case "jpg":
                $mime = "image/jpeg";
                break;
            case "tif":
                $mime = "image/tiff";
                break;
            case "tiff":
                $mime = "image/tiff";
                break;
            case "txt":
                $mime = "text/plain";
                break;
            case "xls":
                $mime = "application/vnd.ms-excel";
                break;
            case "xlsx":
                $mime = "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
                break;
            case "zip":
                $mime = "application/zip";
                break;
            default:
                $mime = "";
                break;
        }

        return $mime;
    }
}

if (!function_exists('getMultipleValue')) {

    function getMultipleValue($table, $commaVal, $condCol, $dataCol)
    {
        $arrayCond = string_to_array($commaVal);

        $returnVal = DB::table($table)->whereIn($condCol, $arrayCond)->pluck($dataCol);

        $returnVal = array_to_string($returnVal->toArray(), ', ');


        return  $returnVal;
    }
}

if (!function_exists('selectIfInString')) {

    function selectIfInString($value, $commaVal)
    {
        $arrayVal = string_to_array($commaVal);

        if (in_array($value, $arrayVal)) {
            $returnVal = "Selected";
        } else {
            $returnVal = "";
        }

        return  $returnVal;
    }
}

if (!function_exists('selectIfInArray')) {

    function selectIfInArray($value, $arrayVal)
    {

        if (in_array($value, $arrayVal)) {
            $returnVal = "Selected";
        } else {
            $returnVal = "";
        }

        return  $returnVal;
    }
}

if (!function_exists('getDiscountPercent')) {

    function getDiscountPercent($total_amount, $discount_amount)
    {

        if (
            $discount_amount == 0 || $discount_amount == '' || $discount_amount == null ||
            $total_amount == 0 || $total_amount == '' || $total_amount == null
        ) {
            return 0;
        }


        $discount_percent = round(($discount_amount / $total_amount) * 100, 2);
        return  100 - $discount_percent;
    }
}

if (!function_exists('getProfileImage')) {

    function getProfileImage($image)
    {
        if ($image == null || $image == '') {
            return asset('public/assets/images/avatars/default_profile.png');
        } else {
            $file = asset('public/uploads/profile/' . $image);
            if (does_url_exists($file)) {
                return asset('public/uploads/profile/' . $image);
            }
            return asset('public/asset/admin/images/avatars/default_profile.png');
        }
    }
}

if (!function_exists('does_url_exists')) {
    function does_url_exists($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($code == 200) {
            $status = true;
        } else {
            $status = false;
        }
        curl_close($ch);
        return $status;
    }
}

if (!function_exists('getSequenceno')) {
    function getSequenceno($date, $id)
    {

        $d = strtotime($date);
        $seqno = date("ym", $d) . "0000" . $id;

        return $seqno;
    }
}

if (!function_exists('getReferenceSequenceNo')) {
    function getReferenceSequenceNo($id)
    {
        $ref_seq = DB::table('audit_ncr')
            ->select(
                'audit_ncr.*',
                'audit_plan_location.*',
                'audit_plan.*',
                'audit_ncr.id as audit_ncr_id',
                'audit_ncr.created_at as audit_ncr_created_at',
                'audit_ncr.bu_id as audit_ncr_bu_id'
            )
            ->leftJoin('audit_plan_location', 'audit_plan_location.id', '=', 'audit_ncr.audit_plan_location_id')
            ->leftJoin('audit_plan', 'audit_plan.id', '=', 'audit_ncr.audit_plan_id')
            ->where('audit_ncr.id', $id)
            ->first();

        if (!$ref_seq) {
            return null;
        }

        $formType = ($ref_seq->audit_form_type == 1) ? 'NCR' : 'OFI';

        $location = ($ref_seq->bu_id == 1)
            ? getSubLocationName($ref_seq->sub_location_id)
            : getLocationName($ref_seq->location_id);

        $year = Carbon::now()->format('Y');

        $departmentId = getDepartmentId($ref_seq->department_id);

        $merge_seq = getAuditStandard($ref_seq->standard_id) . '/' .
            $location . '/' .
            $formType . '/' .
            $departmentId . '/' .
            $ref_seq->audit_plan_auto_id . '-' . $year;


        return $merge_seq;
    }
}


if (!function_exists('SanitizeInput')) {
    function SanitizeInput($string = '')
    {
        $returnString = preg_replace('/[^a-zA-Z0-9&-_! ]/s', '', $string);
        return $returnString;
    }
}

if (!function_exists('SanitizeInputArray')) {
    function SanitizeInputArray($input = [])
    {
        $returnArray = [];
        for ($i = 0; $i < count($input); $i++) {
            $returnArray[$i] = preg_replace('/[^a-zA-Z0-9&-_! ]/s', '', $input[$i]);
        }

        return $returnArray;
    }
}

if (!function_exists('getCustomColumn')) {

    function getCustomColumn($table, $columnName, $condCol, $dataCol)
    {
        $returnVal = DB::table($table)->where($condCol, $columnName)->first();

        return $returnVal->$dataCol;
    }
}

if (!function_exists('string_replace_custom')) {

    function string_replace_custom($replace_array, $replace_with, $string)
    {
        $returnVal = $string;
        foreach ($replace_array as $replace) {
            if (str_contains($string, $replace))
                $returnVal = str_replace($replace, $replace_with, $returnVal);
        }
        return $returnVal;
    }
}

if (!function_exists('getSelected')) {

    function getSelected($value, $check)
    {
        $status = "";
        if ($value != $check) {
            $status = "";
        } elseif ($value == $check) {
            $status = "selected";
        } else {
            $status = "";
        }

        return $status;
    }
}

if (!function_exists('getUser')) {

    function getUser($id)
    {
        return User::find($id);
    }
}

if (!function_exists('getAtarIncStatus')) {

    function getAtarIncStatus($userid)
    {

        $Doc_status = DB::table(ATAR_STAT)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

        if ($Doc_status == null) {
            return '';
        } else {
            return $Doc_status->status_text;
        }
    }
}

if (!function_exists('getPlantHead')) {
    function getPlantHead($plant_id, $plant_head_role)
    {
        $employees = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('unit', $plant_id)
            ->where('user_role', $plant_head_role)
            ->get();

        if (!$employees->isEmpty()) {
            return $employees->toArray();
        }

        return [];
    }
}

if (!function_exists('generateNumberArray')) {

    function generateNumberArray($number, $multiplier = '')
    {
        if ($multiplier  == '') {
            return range(1, $number);
        } else {
            return range(1, $number, $multiplier);
        }
    }
}

if (!function_exists('getUserRoleName')) {

    function getUserRoleName($userid)
    {
        $user =  User::find($userid);
        // dd($user);

        $userroleid = string_to_array($user->role);
        $roleName = array_to_string(UserRole::whereIn('id', $userroleid)->pluck('role_name')->toArray(), ", ");

        return $roleName;
    }
}

if (!function_exists('getDeptHead')) {
    function getDeptHead($dept_id, $dept_head_role)
    {
        $employees = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('department', $dept_id)
            ->where('user_role', $dept_head_role)
            ->get();

        if (!$employees->isEmpty()) {
            return $employees->toArray();
        }

        return [];
    }
}

if (!function_exists('getReviewers')) {
    function getReviewers($reviewer_role)
    {
        $employees = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('user_role', $reviewer_role)
            ->get();

        if (!$employees->isEmpty()) {
            return $employees->toArray();
        }

        return [];
    }
}

if (!function_exists('getReviewersId')) {
    function getReviewersId($reviewer_role)
    {
        return DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('user_role', $reviewer_role)
            ->pluck('user_id')      // 👈 only ID column
            ->toArray();       // 👈 return as array
    }
}


if (!function_exists('getUserRoleId')) {

    function getUserRoleId($userid)
    {

       if (empty($userid)) {
            return [];
        }


        $user =  User::find($userid);

        $userroleid = string_to_array($user->role);

        $roleids = UserRole::whereIn('id', $userroleid)->pluck('id')->toArray();

        return $roleids;
    }
}

if (!function_exists('getUserrole')) {
    function getUserrole($userid)
    {

        $User_role = DB::table(USR_ROLE)->select('role_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($User_role == null) {
            return '';
        } else {
            return $User_role->role_name;
        }
    }
}

if (!function_exists('getEmployeedesignationid')) {

    function getEmployeedesignationid($userid)
    {

        $designations = DB::table(MAS_EMP)->select('designation')->where('user_id', $userid)->where('trash', 'NO')->first();

        if ($designations == null) {
            return '';
        } else {
            return $designations->designation;
        }
    }
}

if (!function_exists('getEmployeeprojectid')) {

    function getEmployeeprojectid($userid)
    {

        $projectid = DB::table(MAS_EMP)->select('project')->where('user_id', $userid)->where('trash', 'NO')->first();

        if ($projectid == null) {
            return null;
        } else {
            return $projectid->project;
        }
    }
}
if (!function_exists('isAdmin')) {

    function isAdmin()
    {
        if (in_array(ROLE_SUPERADMIN, getUserRoleId(Auth::id())) || in_array(ROLE_ADMIN, getUserRoleId(Auth::id()))) {
            return TRUE;
        }

        return FALSE;
    }
}

if (!function_exists('CheckUserRole')) {

    function CheckUserRole($roleId)
    {

        $user =  User::find(Auth::id());

        $userroleid = string_to_array($user->role);

        $roleids = UserRole::whereIn('id', $userroleid)->pluck('id')->toArray();

        if (in_array($roleId, $roleids)) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
}

if (!function_exists('CheckUserPermission')) {

    function CheckUserPermission($permissionType)
    {
        $userRoleId = Auth::user()->role;

        $currentPath = Request::path();
        // dd($currentPath);
        $menuId = LeftMenu::where('link', 'LIKE', "%{$currentPath}%")->select('id')->first();

        if (!$menuId) {
            return false;
        }
        $leftmenu_id =  $menuId->id;

        $userPermission = UserPermission::where('role_id', $userRoleId)
            ->where('menu_id', $leftmenu_id)
            ->value('role_permissions');


        if ($userPermission) {
            $permissionsArray = json_decode($userPermission, true);
            return isset($permissionsArray[$permissionType]) && $permissionsArray[$permissionType] == 1;
        }

        return false;
    }
}

if (!function_exists('getEventType')) {
    function getEventType($type_ids)
    {
        $ids = is_array($type_ids) ? $type_ids : explode(',', $type_ids);
        $ids = array_filter(array_map('intval', $ids));
        if (empty($ids)) {
            return [];
        }
        $eventTypes = DB::table(MAS_EVN_TYP)
            ->where('event_type_status', 1)
            ->where('trash', 'NO')
            ->whereIn('event_type_id', $ids)
            ->pluck('event_type_name', 'event_type_id')
            ->toArray();

        return $eventTypes;
    }
}

if (!function_exists('getsingleUseremail')) {

    function getsingleUseremail($userid)
    {
        $user = DB::table(MAS_EMP)->select('email')->where('user_id', $userid)->where('trash', 'NO')->first();
        if ($user == null) {
            return '';
        } else {
            return $user->email;
        }
    }
}
if (!function_exists('getMultiUseremail')) {

    function getMultiUseremail(array $userIds)
    {
        $users = DB::table(MAS_EMP)
            ->whereIn('user_id', $userIds)
            ->where('trash', 'NO')
            ->pluck('email')
            ->toArray();

        // dd($users);
        return $users;
    }
}
if (!function_exists('getEventRelate')) {
    function getEventRelate($relate_ids)
    {
        $ids = is_array($relate_ids) ? $relate_ids : explode(',', $relate_ids);
        $ids = array_filter(array_map('intval', $ids));
        if (empty($ids)) {
            return [];
        }
        $eventRelates = DB::table(MAS_EVN_RELT)
            ->where('incident_event_status', 1)
            ->where('trash', 'NO')
            ->whereIn('incident_event_id', $ids)
            ->pluck('incident_event_name', 'incident_event_id')
            ->toArray();
        return $eventRelates;
    }
}

if (!function_exists('getEndDate')) {

    function getEndDate($fromdate, $addValue, $type = 1, $endDate = "")
    {

        $fromdate = DateTime::createFromFormat('d-m-Y', $fromdate);

        $futureDateTarget = new DateTime($fromdate->format('Y-m-d'));

        if ($type === 1) {
            $addValue = $addValue - 1;
            $futureDateTarget->modify('+' . $addValue . ' days');
        } elseif ($type === 2) {
            $futureDateTarget->modify('+' . $addValue . ' months');
        } elseif ($type === 3) {
            $futureDateTarget->modify('+' . $addValue . ' years');
        } else {
            return null;
        }

        if ($endDate != '') {
            $endDate = DateTime::createFromFormat('d-m-Y', $endDate);
            if ($endDate && $futureDateTarget > $endDate) {
                $futureDateTarget = $endDate;
            }
        }

        $formattedDate = $futureDateTarget->format('d-m-Y');
        return $formattedDate;
    }
}

if (!function_exists('replaceNullWithEmpty')) {

    function replaceNullWithEmpty(&$item, $key)
    {
        if (is_array($item)) {
            array_walk_recursive($item, 'replaceNullWithEmpty');
        } else {
            $item = ($item === null) ? "" : $item;
        }
    }
}

if (!function_exists('profileImage')) {

    function profileImage($userid)
    {

        $user =  User::find($userid);

        if ($user->profile_image == null ||  $user->profile_image == '') {

            $profile_image = 'assets/admin/images/avatars/default_profile.png';
        } else {

            $imagePath = 'uploads/profile/' . $user->profile_image;
            if (File::exists($imagePath)) {
                $profile_image = $imagePath;
            } else {
                $profile_image = 'assets/admin/images/avatars/default_profile.png';
            }
        }

        return $profile_image;
    }
}

if (!function_exists('timeago')) {

    function timeago($datetime)
    {
        $created = new Carbon($datetime);
        $now = Carbon::now();
        $diff = $created->diffInSeconds($now);

        if ($diff < 10) {
            $diff = round($diff);
            return $diff . ' seconds ago';
        } elseif ($diff < 60) {
            $diff = round($diff);
            return $diff . ' seconds ago';
        } elseif ($diff < 3600) {
            $minutes = round($diff / 60);
            return $minutes . ' minutes ago';
        } elseif ($diff < 36000) {
            $hours = round($diff / 3600);
            return $hours . ' hours ago';
        } elseif ($created->isToday()) {
            return $created->format('g:i A'); // Today, display only time
        } elseif ($created->isYesterday()) {
            return 'Yesterday';
        } elseif ($diff < 2419200) {
            $days = round($created->diffInDays($now));
            return $days . ' days ago';
        } elseif ($diff < 7257600) {
            $months = round($created->diffInMonths($now));
            return $months . ' months ago';
        } elseif ($diff < 31536000) {
            $years = round($created->diffInYears($now));
            return $years . ' years ago';
        } else {
            $years = round($created->diffInYears($now));
            return $years . ' years ago';
        }

        return $created->format('F j, Y'); // Default format
    }
}

if (!function_exists('getHost')) {

    function getHost()
    {
        return env('APP_URL', "");
    }
}

if (!function_exists('notificationSave')) {

    function notificationSave($data = [])
    {

        Notification::create($data);
    }
}

if (!function_exists('mobilePushNotification')) {

    function mobilePushNotification($userId, $data)
    {
        /**
         * Get Android FCM Token
         */

        $androidToken = getFCMtoken($userId, $type = 'android')->toArray();
        androidNotification($androidToken, $data);

        /**
         * Get iOS FCM Token
         */

        $iosToken = getFCMtoken($userId, $type = 'ios')->toArray();
        iosNotification($iosToken, $data);
    }
}

if (!function_exists('getFCMtoken')) {

    function getFCMtoken($userId, $type = '')
    {

        $fcmToken =  FcmToken::select('token');
        $fcmToken = $fcmToken->where('user_id', $userId);

        if ($type != '') {
            $fcmToken = $fcmToken->where('device_type', $type);
        }

        $fcmToken = $fcmToken->pluck('token');

        return $fcmToken;
    }
}

// if (!function_exists('androidNotification')) {

//     function androidNotification($deviceTokens, $data)
//     {

//         if (count($deviceTokens) > 0) {
//             $messaging = app('firebase.messaging');
//             $message = CloudMessage::fromArray([

//                 'notification' => [
//                     "title" => $data['title'],
//                     "body" => $data['message'],

//                 ],
//             ]);

//             $data = $messaging->sendMulticast($message, $deviceTokens);

//         }
//     }
// }
function androidNotification($deviceTokens, $data)
{
    if (count($deviceTokens) > 0) {

        $messaging = app('firebase.messaging');

        $message = CloudMessage::fromArray([

            'notification' => [
                "title" => $data['title'],
                "body" => $data['message'],
            ],

        ]);

        $response = $messaging->sendMulticast($message, $deviceTokens);

        dd([
            'success' => $response->successes()->count(),
            'failure' => $response->failures()->count(),
        ]);
    }
}
if (!function_exists('iosNotification')) {

    function iosNotification($deviceTokens, $data)
    {

        if (count($deviceTokens) > 0) {
            $messaging = app('firebase.messaging');
            $message = CloudMessage::fromArray([

                'notification' => [
                    "title" => $data['title'],
                    "body" => $data['message'],

                ],
            ]);

            $data = $messaging->sendMulticast($message, $deviceTokens);
        }
    }
}

if (!function_exists('removeSpace')) {

    function removeSpace($value)
    {
        $value = str_replace(' ', '', $value);
        $value = preg_replace('/\s+/', '', $value);

        return $value;
    }
}

if (!function_exists('get_financial_year_dates')) {
    function get_financial_year_dates($input_date = null)
    {
        if ($input_date === null) {
            $input_date = date('Y-m-d');
        }

        $dateComparison = date('m-d', strtotime($input_date));

        if ($dateComparison < '04-01') {
            $currentYear = date('Y', strtotime($input_date)) - 1;
        } else {
            $currentYear = date('Y', strtotime($input_date));
        }

        $financialYearStart = date('Y-04-01', strtotime($currentYear . '-04-01'));
        $financialYearEnd = date('Y-03-31', strtotime(($currentYear + 1) . '-03-31'));

        return [
            'start_date' => $financialYearStart,
            'end_date' => $financialYearEnd
        ];
    }
}

if (!function_exists('getautogen')) {
    function getautogen($number)
    {
        if ($number < 10000) {
            $number = "0" . $number;
        }
        if ($number < 1000) {
            $number = "0" . $number;
        }
        if ($number < 100) {
            $number = "0" . $number;
        }
        if ($number < 10) {
            $number = "0" . $number;
        }
        return $number;
    }
}

if (!function_exists('public_path')) {

    function public_path($value = "")
    {
        return config('constants.ADMIN_URL') . "public/" . $value;
    }
}

if (!function_exists('public_css')) {

    function public_css($value = "")
    {
        return config('constants.ADMIN_URL') . "public/assets/css/" . $value;
    }
}

if (!function_exists('public_js')) {

    function public_js($value = "")
    {
        return config('constants.ADMIN_URL') . "public/assets/js/" . $value;
    }
}

if (!function_exists('public_plugins')) {

    function public_plugins($value = "")
    {
        return config('constants.ADMIN_URL') . "public/assets/plugins/" . $value;
    }
}

if (!function_exists('public_image')) {

    function public_image($value = "")
    {
        return config('constants.ADMIN_URL') . "public/assets/images/" . $value;
    }
}

if (!function_exists('uploadFile')) {

    function uploadFile($file, $folder, $fileName, $disk = 'public')
    {

        if (!Storage::disk($disk)->exists($folder)) {
            Storage::disk($disk)->makeDirectory($folder);
        }

        Storage::disk($disk)->putFileAs($folder, $file, $fileName);

        return $folder . '/' . $fileName;
    }
}

if (!function_exists('private_storage')) {
    function private_storage($link)
    {

        return storage_path('app/public/' . $link);
    }
}

if (!function_exists('getroleuserid')) {

    function getroleuserid($roleid)
    {
        return $userdetails =    User::whereRaw('FIND_IN_SET(' . $roleid . ', role)')->pluck('id');
    }
}

if (!function_exists('secondsToMinutesAndSeconds')) {
    /**
     * Convert seconds to minutes and seconds.
     *
     * @param int $seconds
     * @return string
     */
    function secondsToMinutesAndSeconds($seconds)
    {
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        return sprintf('%02d:%02d', $minutes, $remainingSeconds);
    }
}

if (!function_exists('getMonth')) {
    function getMonth($created_at)
    {
        $month_name = Carbon::parse($created_at)->format('F');
        return $month_name;
    }

    if (!function_exists('getPpename')) {

        function getPpename($userid)
        {

            $ppe_name = DB::table('masters_ppetype')->select('ppe_type')->where('id', $userid)->where('trash', 'NO')->first();

            if ($ppe_name == null) {
                return '';
            } else {
                return $ppe_name->ppe_type;
            }
        }
    }

    if (!function_exists('getConstants')) {

        function getConstants($value = "")
        {
            $data = DB::table(TABL_CANST)->get();

            if ($data) {
                return $data;
            }
            return false;
        }
    }

    if (!function_exists('GenerateOTP')) {

        function GenerateOTP($value, $type)
        {
            $otp = rand(100000, 999999);
            $contact = $value;
            $type = $type;

            $insert_array = [
                'otp' => $otp,
                'contact_details' => $contact,
                'type' => $type,
                'expires_at' => Carbon::now()->addMinutes(10),
            ];

            $data = DB::table('template_admin_temp_otp')->insert($insert_array);
            return $insert_array;
        }
    }



    if (!function_exists('getTwofactorAuthentication')) {

        function getTwofactorAuthentication($value = "")
        {
            $data = DB::table(TABL_CANST)->where('name', TWO_FACTOR_AUTHENTICATION)->first();

            if ($data) {
                return $data->value;
            }
            return false;
        }
    }
}


if (!function_exists('getYearArray')) {
    function getYearArray($startYear = null)
    {
        $currentYear = date('Y');
        $startYear = $startYear ?? $currentYear;
        return range($startYear, 2023);
    }
}

if (!function_exists('getMonthsArray')) {
    function getMonthsArray()
    {
        return [
            ['value' => 'January', 'name' => 'January'],
            ['value' => 'February', 'name' => 'February'],
            ['value' => 'March', 'name' => 'March'],
            ['value' => 'April', 'name' => 'April'],
            ['value' => 'May', 'name' => 'May'],
            ['value' => 'June', 'name' => 'June'],
            ['value' => 'July', 'name' => 'July'],
            ['value' => 'August', 'name' => 'August'],
            ['value' => 'September', 'name' => 'September'],
            ['value' => 'October', 'name' => 'October'],
            ['value' => 'November', 'name' => 'November'],
            ['value' => 'December', 'name' => 'December'],
        ];
    }
}

if (!function_exists('getAllLoginSliderImg')) {

    function getAllLoginSliderImg()
    {
        $data = LoginPageImages::get();

        if ($data) {
            return $data;
        }

        return false;
    }
}

if (!function_exists('getAllUserName')) {

    function getAllUserName($userids)
    {

        $userid = string_to_array($userids);

        $UserName = array_to_string(User::whereIn('id', $userid)->pluck('name')->toArray(), ", ");
        // dd($UserName);
        return $UserName;
    }
}


if (!function_exists('getAllhomeSliderImg')) {

    function getAllhomeSliderImg()
    {
        $data = HomePageImages::get();

        if ($data) {
            return $data;
        }

        return false;
    }
}

if (!function_exists('exportsamplefile')) {
    function exportsamplefile($type)
    {
        return UploadLogType::where('key_name', $type)->first();
    }
}

if (!function_exists('getClauseTempDownloadUrl')) {
    function getClauseTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }


        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Clause/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.clauseFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}
if (!function_exists('getTempDownloadUrl')) {
    function getTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/UAUC/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.file',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}
if (!function_exists('getLineTempDownloadUrl')) {
    function getLineTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/LINE/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.lineMasterFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getTypeTempDownloadUrl')) {
    function getTypeTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/TYPE/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.typeMasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getPositionTempDownloadUrl')) {
    function getPositionTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/position_master/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.positioMasterFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getBusinessUnitManagemeentTempDownloadUrl')) {
    function getBusinessUnitManagemeentTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/BusinessUnitManagement/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.businessunitmanagementmasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getDepartmentTempDownloadUrl')) {
    function getDepartmentTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Department/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.departmentmasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getChecklistSubTypeTempDownloadUrl')) {
    function getChecklistSubTypeTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/CheckListSubType/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.checklistsubtypemasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getEmployeefieldvalueTempDownloadUrl')) {
    function getEmployeefieldvalueTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Employeefieldvalue/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.employeefieldvaluemasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getDivisionTempDownloadUrl')) {
    function getDivisionTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Division/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.divisionFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getEmployeeTempDownloadUrl')) {
    function getEmployeeTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Employee/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.employeeFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getSubLocationTempDownloadUrl')) {
    function getSubLocationTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Sublocation/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.subLocationFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getLocationTempDownloadUrl')) {
    function getLocationTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Location/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.locationFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getemployee_field_nameTempDownloadUrl')) {
    function getemployee_field_nameTempDownloadUrl($filePath)

    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/employee_field_name/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.employee_field_nameFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getStandardTempDownloadUrl')) {
    function getStandardTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Standard/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.standardFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getchecklistsubtypedataTempDownloadUrl')) {
    function getchecklistsubtypedataTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Checklist_sub_type_name_data/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.checklist_SubType_Data_NameFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getChecklistTempDownloadUrl')) {
    function getChecklistTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/checklist/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.checklistFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

    if (!function_exists('uniqueIntRefId')) {

        function uniqueIntRefId(
            string $key_word,
            string $table,
            string $select,
            string $primaryId = '',
            array $where = []
        ) {
            // Remove trailing - or /
            $lastChar = substr($key_word, -1);
            if ($lastChar === '-' || $lastChar === '/') {
                $key_word = substr($key_word, 0, -1);
            }

            // Get max numeric value
            $cr_id = getIntMaxId($table, $select, $key_word, $primaryId, $where);

            // If keyword empty
            if ($key_word === '') {
                return empty($cr_id) ? '1' : ($cr_id + 1);
            }

            // First record
            if (empty($cr_id)) {
                return $key_word . '-00001';
            }

            // If where condition exists → no increment
            if (!empty($where)) {
                return $key_word . '-' . str_pad($cr_id, 5, '0', STR_PAD_LEFT);
            }

            // Increment
            $cr_id++;

            return $key_word . '-' . str_pad($cr_id, 5, '0', STR_PAD_LEFT);
        }
    }

    if (!function_exists('getIntMaxId')) {

        function getIntMaxId(
            string $table,
            string $column,
            string $key_word = '',
            string $primaryId = '',
            array $where = []
        ) {
            $query = DB::table($table);

            // WHERE conditions
            foreach ($where as $key => $value) {
                $query->where($key, $value);
            }

            // Keyword-based ID
            if (!empty($key_word)) {
                $query->where($column, 'LIKE', $key_word . '-%');

                // Extract numeric part after last dash
                $query->selectRaw(
                    "MAX(CAST(SUBSTRING_INDEX($column, '-', -1) AS UNSIGNED)) as max_id"
                );
            } else {
                $query->selectRaw("MAX($column) as max_id");
            }

            // Ignore current record (for update case)
            if (!empty($primaryId)) {
                $query->where('id', '!=', $primaryId);
            }

            return $query->value('max_id');
        }
    }

if (!function_exists('getIncidentActivityTempDownloadUrl')) {
    function getIncidentActivityTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/IncidentActivity/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.incidentActivityFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getIncidentCategoryTempDownloadUrl')) {
    function getIncidentCategoryTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/IncidentCategory/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.incidentCategoryFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getIncidentClassificationTempDownloadUrl')) {
    function getIncidentClassificationTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/IncidentClassification/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.incidentClassificationFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getOperationalIncidentTemDownloadUrl')) {
    function getOperationalIncidentTemDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/OperationalIncident/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.operationalIncidentFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}


if (!function_exists('getSafetyBriefingMaterialTempDownloadUrl')) {
    function getSafetyBriefingMaterialTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/LearningManagement/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.safetyBriefingMaterialFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getActmasterTempDownloadUrl')) {
    function getActmasterTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/Act_master/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.actmasterFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('geteventtypeTempDownloadUrl')) {
    function geteventtypeTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/IncidentEventType/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.event_typeNameFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

if (!function_exists('getlocationcategoryTempDownloadUrl')) {
    function getlocationcategoryTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/IncidentLocationCategory/' . $filename);

        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.location_categoryNameFile',
            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }
}

function getUAUCtypeNameByid($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Unsafe Act';
            break;
        case "2":
            $status_name = 'Unsafe Condition';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getUAUCcategoryIdbyName($type)
{

    switch ($type) {
        case "Unsafe Act":
            $status_name = '1';
            break;
        case "Unsafe Condition":
            $status_name = '2';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}


function getLearningManagementType($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Visitor';
            break;
        case "2":
            $status_name = 'Contractor';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getSafetyBriefingType($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Online';
            break;
        case "2":
            $status_name = 'Physical';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getActionTakenNameByid($actionTaken)
{

    switch ($actionTaken) {
        case "1":
            $status_name = 'Yes';
            break;
        case "2":
            $status_name = 'No';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

if (!function_exists('BUname')) {

    function BUname($id)
    {
        $data = BusinessUnitManagement::select('businees_unit_name')->where('id', $id)->where('trash', 'no')->first();

        if ($data) {
            return $data->businees_unit_name;
        }

        return false;
    }
}

if (!function_exists('getOperationalIncident')) {

    function getOperationalIncident($id)
    {
        $data = OperationalIncident::select('operational_incident')->where('id', $id)->where('trash', 'no')->first();

        if ($data) {
            return $data->operational_incident;
        }

        return false;
    }
}



if (!function_exists('GetMasterOption')) {

    function GetMasterOption($id)
    {
        $data = EmployeeFieldValue::where('field_name_id', $id)->where('trash', 'no')->get();

        if ($data) {
            return $data;
        }

        return false;
    }
}

if (!function_exists('Username')) {

    function Username($userid)
    {

        $user = DB::table('master_employee')->select('name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->name;
        }
    }
}

if (!function_exists('typename')) {

    function typename($userid)
    {

        $user = DB::table('inspection_master_checklist')->select('check_list_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->check_list_name;
        }
    }
}

if (!function_exists('getFieldname')) {

    function getFieldname($userid)
    {

        $fieldname = DB::table('master_employee_field_name')->select('field_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($fieldname == null) {
            return '';
        } else {
            return $fieldname->field_name;
        }
    }
}

function getPosition($id)
{

    $position = DB::table('master_position')
        ->select('position_name')
        ->where('id', $id)
        ->first();

    if ($position) {
        return $position->position_name;
    } else {
        return null;
    }
}

function getUserEmpID($id)
{

    $UserEmpID = DB::table('users')
        ->select('emp_id')
        ->where('id', $id)
        ->first();

    if ($UserEmpID) {
        return $UserEmpID->emp_id;
    } else {
        return null;
    }
}

function getUserPhoneNumber($id)
{

    $UserPhoneNumber = DB::table('users')
        ->select('mobile')
        ->where('id', $id)
        ->first();

    if ($UserPhoneNumber) {
        return $UserPhoneNumber->mobile;
    } else {
        return null;
    }
}

function getDepartment($id)
{

    $department = DB::table('masters_department')
        ->select('department_name')
        ->where('id', $id)
        ->first();

    if ($department) {
        return $department->department_name;
    } else {
        return null;
    }
}

function getLineNamebyId($id)
{
    $lineName = DB::table('master_line_master')->select('line_name')->where('id', $id)->first();
    return $lineName->line_name ?? '';
}

function getTypeNamebyId($id)
{
    $type_name = DB::table('master_type_master')->select('type_name')->where('id', $id)->first();
    return $type_name->type_name ?? '';
}


if (!function_exists('getAllLines')) {
    function getAllLines()
    {
        return Line::where('status', 1)->get();
    }
}


function getSubLocationName($id)
{
    $sub_loc_name = DB::table('master_sub_location_master')->select('sub_location_name')->where('id', $id)->first();
    return $sub_loc_name->sub_location_name ?? '';
}


function getBusinessUnit($id)
{

    $businees_unit = DB::table('master_businees_unit_management')
        ->select('businees_unit_name')
        ->where('id', $id)
        ->first();

    if ($businees_unit) {
        return $businees_unit->businees_unit_name;
    } else {
        return null;
    }
}



function getBusiness()
{

    $businees_unit = DB::table('master_businees_unit_management')->get();
    if ($businees_unit) {
        return $businees_unit;
    } else {
        return false;
    }
}

function getAuditStandard($id)
{

    $standard = DB::table('audit_master_audit_standard')
        ->select('standard_name')
        ->where('id', $id)
        ->first();

    if ($standard) {
        return $standard->standard_name;
    } else {
        return null;
    }
}

function getAuditStandardid($id)
{
    $standard = DB::table('audit_master_audit_standard')
        ->select('standard_name')
        ->where('id', $id)
        ->first();

    if ($standard) {
        $standardId = explode('-', $standard->standard_name)[0];
        return trim($standardId);
    } else {
        return null;
    }
}



function getHazardIssueName($id)
{

    $hazard_issue = DB::table('uauc_master_hazard_issue')
        ->select('hazard_issue')
        ->where('id', $id)
        ->first();

    if ($hazard_issue) {
        return $hazard_issue->hazard_issue;
    } else {
        return null;
    }
}

function getActiveStatus($status)
{

    switch ($status) {
        case "0":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">In-Active</span>';
            break;
        case "1":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Active</span>';
            break;

        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getActionStatus($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Accept - Closed';
            break;
        case "2":
            $status_name = 'Reassign';
            break;
        case "3":
            $status_name = 'Irrelevant - Closed';
            break;
        case "4":
            $status_name = 'Duplicate - Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayUAUCFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge pending-status" style="padding: 0.55em .4em;">PIC Pending</span>';
            break;
        case "6":
            $status_name = '<span class="badge approve-status" style="padding: 0.55em .4em;">Irrelevant - Closed</span>';
            break;
        case "7":
            $status_name = '<span class="badge approve-status" style="padding: 0.55em .4em;">Accept - Closed</span>';
            break;
        case "8":
            $status_name = '<span class="badge approve-status" style="padding: 0.55em .4em;">Closed</span>';
            break;
        case "9":
            $status_name = '<span class="badge approve-status" style="padding: 0.55em .4em;">Duplicate - Closed</span>';
            break;
        case "10":
            $status_name = '<span class="badge pending-status" style="padding: 0.55em .4em;">Job Owner Action Pending</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAPIReportUAUCFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'PIC Pending';
            break;
        case "6":
            $status_name = 'Irrelevant - Closed';
            break;
        case "7":
            $status_name = 'Accept - Closed';
            break;
        case "8":
            $status_name = 'Closed';
            break;
        case "9":
            $status_name = 'Duplicate - Closed';
            break;
        case "10":
            $status_name = 'Job Owner Action Pending';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}


function DisplayReportUAUCFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'UAUC Form Reported';
            break;
        case "6":
            $status_name = 'Irrelevant - Closed';
            break;
        case "7":
            $status_name = 'Accept - Closed';
            break;
        case "8":
            $status_name = 'Closed';
            break;
        case "9":
            $status_name = 'Duplicate - Closed';
            break;
        case "10":
            $status_name = 'Job Owner Action Pending';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayIncidentFormStatus($status)
{

    switch ($status) {
        case INCIDENT_NOTIFICATION_PENDING:
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Preliminary Investigation Pending</span>';
            break;
        case INCIDENT_NOTIFICATION_APPROVED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Investigation Pending</span>';
            break;
        case INCIDENT_NOTIFICATION_CAR_ACTION_PENDING:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Incident CAR Action Pending</span>';
            break;
        case INCIDENT_NOTIFICATION_IRRELEVENT:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Incident Notification Irrelevant</span>';
            break;
        case INCIDENT_NOTIFICATION_CAR_CLOSED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Incident CAR & Incident Notification Closed</span>';
            break;
        case INCIDENT_NOTIFICATION_INCIDENT_CLOSED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Incident Investigation & Incident Notification Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayIncidentNotificationFormStatus($status)
{

    switch ($status) {
        case INCIDENT_NOTIFICATION_PENDING:
            $status_name = 'Preliminary Investigation Pending';
            break;
        case INCIDENT_NOTIFICATION_APPROVED:
            $status_name = 'Investigation Pending';
            break;
        case INCIDENT_NOTIFICATION_CAR_ACTION_PENDING:
            $status_name = 'Incident CAR Action Pending';
            break;
        case INCIDENT_NOTIFICATION_IRRELEVENT:
            $status_name = 'Investigation Irrelevant';
            break;
        case INCIDENT_NOTIFICATION_CAR_CLOSED:
            $status_name = 'Incident CAR & Incident Notification Closed';
            break;
        case INCIDENT_NOTIFICATION_INCIDENT_CLOSED:
            $status_name = 'Incident Investigation & Incident Notification Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}


if (!function_exists('getEmployeename')) {

    function getEmployeename($userid)
    {

        $employee_name = DB::table(MAS_EMP)->select('emp_name')->where('user_id', $userid)->where('trash', 'NO')->first();

        if ($employee_name == null) {
            return '';
        } else {
            return $employee_name->emp_name;
        }
    }
}

if (!function_exists('getEmpUsername')) {
    function getEmpUsername($userid)
    {
        $user = DB::table(USRS)->select('name')->where('emp_id', $userid)->where('trash', 'NO')->first();
        if ($user == null) {
            return '';
        } else {
            return $user->name;
        }
    }
}
function getAudittypeNameByid($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Internal';
            break;
        case "2":
            $status_name = 'External';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAuditFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Audit Plan Reviewer Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Audit Plan Approver Pending</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Audit Plan Reviewer Rejected</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Audit in Progress</span>';
            break;
        case "5":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Audit Plan Approver Rejected</span>';
            break;
        case "6":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Audit Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAPIAuditFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Audit Plan Reviewer Pending';
            break;
        case "2":
            $status_name = 'Audit Plan Approver Pending';
            break;
        case "3":
            $status_name = 'Audit Plan Reviewer Rejected';
            break;
        case "4":
            $status_name = 'Audit in Progress';
            break;
        case "5":
            $status_name = 'Audit Plan Approver Rejected';
            break;
        case "6":
            $status_name = 'Audit Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayReportAuditFormStatus($status)
{


    switch ($status) {
        case "1":
            $status_name = 'Audit Plan Reported';
            break;
        case "2":
            $status_name = 'Audit Plan Reviewer Approved';
            break;
        case "3":
            $status_name = 'Audit Plan Reviewer Rejected';
            break;
        case "4":
            $status_name = 'Audit Plan Approver Approved';
            break;
        case "5":
            $status_name = 'Audit Plan Approver Rejected';
            break;
        case "6":
            $status_name = 'Audit Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAuditNCRStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Audit Report Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Lead Auditor Review Pending</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Auditee Review Pending</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Lead Auditor Rejected</span>';
            break;
        case AUDIT_NCR_DRAFT:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Draft</span>';
            break;
        case AUDIT_REPORT_CLOSED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Audit Report Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAPIAuditNCRStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Audit Report Pending';
            break;
        case "2":
            $status_name = 'Lead Auditor Review Pending';
            break;
        case "3":
            $status_name = 'Auditee Review Pending';
            break;
        case "4":
            $status_name = 'Lead Auditor Rejected';
            break;
        case AUDIT_NCR_DRAFT:
            $status_name = 'Draft';
            break;
        case AUDIT_REPORT_CLOSED:
            $status_name = 'Audit Report Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayReportAuditNCRStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Audit Report Enabled';
            break;
        case "2":
            $status_name = 'Audit Report Reported';
            break;
        case "3":
            $status_name = 'Lead auditor Approved';
            break;
        case "4":
            $status_name = 'Lead auditor Rejected';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAuditeeFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Auditee Action Plan Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Lead Auditor Approval Pending</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Auditee Evidence Upload Pending</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Lead Auditor Rejected</span>';
            break;
        case "5":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Lead Auditor NCR/OFI Approval Pending</span>';
            break;
        case "6":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">NCR/OFI Approved-Closed</span>';
            break;
        case "7":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Lead Auditor NCR/OFI Rejected</span>';
            break;
        case "8":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Auditee Acknowledge-Details Pending</span>';
            break;
        case "9":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Auditor Action Plan Approval Pending</span>';
            break;
        case "10":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Auditor Action Plan Rejected</span>';
            break;
        case "11":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Auditor Evidence Approval Pending</span>';
            break;
        case "12":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Auditor Approved</span>';
            break;
        case "13":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Auditor Evidence Rejected</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayAPIAuditeeFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Auditee Action Plan Pending';
            break;
        case "2":
            $status_name = 'Lead Auditor Approval Pending';
            break;
        case "3":
            $status_name = 'Auditee Evidence Upload Pending';
            break;
        case "4":
            $status_name = 'Lead Auditor Rejected';
            break;
        case "5":
            $status_name = 'Lead Auditor NCR/OFI Approval Pending';
            break;
        case "6":
            $status_name = 'NCR/OFI Approved-Closed';
            break;
        case "7":
            $status_name = 'Lead Auditor NCR/OFI Rejected';
            break;
        case "8":
            $status_name = 'Auditee Acknowledge-Details Pending';
            break;
        case "9":
            $status_name = 'Auditor Action Plan Approval Pending';
            break;
        case "10":
            $status_name = 'Auditor Action Plan Rejected';
            break;
        case "11":
            $status_name = 'Auditor Evidence Approval Pending';
            break;
        case "12":
            $status_name = 'Auditor Approved';
            break;
        case "13":
            $status_name = 'Auditor Evidence Rejected';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayReportAuditeeFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Auditee Action Plan Enabled';
            break;
        case "2":
            $status_name = 'Auditee Acknowledge Reported';
            break;
        case "8":
            $status_name = 'Auditee Acknowledge-Details Reported';
            break;
        case "3":
            $status_name = 'Lead Auditor Action Plan Approved';
            break;
        case "4":
            $status_name = 'Lead Auditor Action Plan Rejected';
            break;
        case "5":
            $status_name = 'Auditee Evidence Submitted';
            break;
        // case "6":
        //     $status_name = 'Auditee NCR/OFI Approval reject';
        //     break;
        case "6":
            $status_name = 'Lead Auditor NCR/OFI Approved-Closed';
            break;
        case "7":
            $status_name = 'Lead Auditor NCR/OFI Rejected';
            break;
        case "12":
            $status_name = 'Auditor NCR/OFI Approved';
            break;
        case "10":
            $status_name = 'Auditor NCR/OFI Rejected';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}


function DisplayCompliance($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Yes';
            break;
        case "2":
            $status_name = 'No';
            break;
        case "3":
            $status_name = 'Na';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function DisplaySendTo($status)
{

    switch ($status) {
        case "1":
            $status_name = 'CAR';
            break;
        case "2":
            $status_name = 'Observation';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayInspectionListStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Inspection Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Positive Observation</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Action Pending</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Close</span>';
            break;
        case INSPECTION_LIST_DRAFT:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Draft</span>';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

if (!function_exists('getInspStatus')) {

    function getInspStatus($userid)
    {

        $Obs_status = DB::table(INS_MON_STATUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

        if ($Obs_status == null) {
            return '';
        } else {
            return $Obs_status->status_text;
        }
    }
}

if (!function_exists('getInsRiskLevel')) {

    function getInsRiskLevel($riskid)
    {
        $text = '';
        if ($riskid == 1) {
            $text = "<span style='color:black;background-color:yellow;padding:5px 10px;cursor:pointer'  data-type='1'>Low</span>";
        } else if ($riskid == 2) {
            $text = "<span style='color:white;background-color:green;padding:5px 10px;cursor:pointer' data-type='0'>Medium</span>";
        } else if ($riskid == 3) {
            $text = "<span style='color:white;background-color:red;padding:5px 10px;cursor:pointer' data-type='0'>High</span>";
        } else {
            $text = "<span style='color:black;padding:5px 10px;cursor:pointer' data-type='0'>-</span>";
        }
        return $text;
    }
}
if (!function_exists('getProject')) {

    function getProject($userid)
    {

        $project_name = DB::table(PRO)->select('project_name')->where('id', $userid)->where('status', '1')->first();

        if ($project_name == null) {
            return '';
        } else {
            return $project_name->project_name;
        }
    }
}
function DisplayInspectionListReportStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Inspection Pending';
            break;
        case "2":
            $status_name = 'Positive Observation';
            break;
        case "3":
            $status_name = 'Action Pending';
            break;
        case "4":
            $status_name = 'Close';
            break;
        case INSPECTION_LIST_DRAFT:
            $status_name = 'Draft';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function getChecklistName($id)
{
    $checklist = Checklist::select('check_list_name')
        ->where('id', $id)
        ->first();

    if ($checklist) {
        return $checklist->check_list_name;
    } else {
        return null;
    }
}

function getChecklistSubtypeName($id)
{
    $checklist = CheckListSubType::select('check_list_sub_type_name')
        ->where('id', $id)
        ->first();

    if ($checklist) {
        return $checklist->check_list_sub_type_name;
    } else {
        return null;
    }
}

function getChecklistSubtypeDataName($id)
{
    $checklist = ChecklistSubTypeDataMaster::select('check_list_sub_type_data_name')
        ->where('id', $id)
        ->first();

    if ($checklist) {
        return $checklist->check_list_sub_type_data_name;
    } else {
        return null;
    }
}


function getAuditorRole($role)
{
    switch ($role) {
        case "1":
            $status_name = 'Auditor';
            break;
        case "2":
            $status_name = 'Observer';
            break;
        case "3":
            $status_name = 'Technical Expert';
            break;
        case "4":
            $status_name = 'Sub Coordinator';
            break;

        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getTextInspectionType($type)
{
    switch ($type) {
        case "car":
            $status_name = 'CAR';
            break;
        case "observation":
            $status_name = 'Observation';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getInspectionType($type)
{
    switch ($type) {
        case "1":
            $status_name = 'CAR';
            break;
        case "2":
            $status_name = 'Observation';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function getLinkInspectionType($type)
{
    switch ($type) {
        case "1":
            $status_name = 'car';
            break;
        case "2":
            $status_name = 'observation';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}
if (!function_exists('getNonConformanceName')) {

    function getNonConformanceName($id)
    {

        $nonconformance = DB::table('non_conformance_table')->select('non_conformance')->where('id', $id)->where('trash', 'NO')->first();

        if ($nonconformance == null) {
            return '';
        } else {
            return $nonconformance->non_conformance;
        }
    }
}

function getAuditFormType($type)
{
    switch ($type) {
        case "1":
            $status_name = 'Non-Conformance Report(NCR)';
            break;
        case "2":
            $status_name = 'Opportunities for Improvement(OFI)';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function getAuditeeActionType($type)
{
    switch ($type) {
        case "1":
            $status_name = 'Acknowledge';
            break;
        case "2":
            $status_name = 'Action Plan';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}


function DisplayInspectionStatus($status, $inspection_type)
{

    if ($inspection_type == 1) {
        $text = "CAR -";
    } else {
        $text = "Observation -";
    }

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">' . $text . ' Inspection Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">' . $text . ' PIC Pending</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">' . $text . ' HOD Approval Pending</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">' . $text . ' HOD Rejected</span>';
            break;
        case "5":
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">' . $text . ' Final Approval Pending</span>';
            break;
        case "6":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">' . $text . ' Rejected</span>';
            break;
        case "7":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">' . $text . ' Close</span>';
            break;
        case "8":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">' . $text . ' Inspection Pending</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}



function DisplaySafetyBriefbyContractorStatus($status)
{

    switch ($status) {
        case WAITING_FOR_HSE_BU_APPROVAL:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Waiting For HSE Approval</span>';
            break;
        case SAFETY_BRIEFING_HSE_BU_APPROVED:
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">HSE Approved</span>';
            break;
        case SAFETY_BRIEFING_HSE_BU_REJECTED:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">HSE Rejected</span>';
            break;
    }

    return $status_name;
}


function DisplaySafetyBriefbyContractorStatusApi($status)
{

    switch ($status) {
        case WAITING_FOR_HSE_BU_APPROVAL:
            $status_name = 'Waiting For HSE Approval';
            break;
        case SAFETY_BRIEFING_HSE_BU_APPROVED:
            $status_name = 'HSE Approved';
            break;
        case SAFETY_BRIEFING_HSE_BU_REJECTED:
            $status_name = 'HSE Rejected';
            break;
    }

    return $status_name;
}



if (!function_exists('getUsernameWithID')) {

    function getUsernameWithID($userid)
    {

        $user = DB::table('users')->select('name', 'emp_id')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->name . ' - ' . $user->emp_id;
        }
    }
}

function getCalcificationType($type)
{
    switch ($type) {
        case "1":
            $status_name = 'Major';
            break;
        case "2":
            $status_name = 'Minor';
            break;

        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayInspectionReportStatus($status, $inspection_type)
{

    if ($inspection_type == 1 || $inspection_type == 'car') {
        $text = "CAR -";
    } else {
        $text = "Observation -";
    }

    switch ($status) {
        case "1":
            $status_name = $text . ' Inspection Pending';
            break;
        case "2":
            $status_name = $text . ' PIC Pending';
            break;
        case "3":
            $status_name = $text . ' HOD Approval Pending';
            break;
        case "4":
            $status_name = $text . ' HOD Rejected';
            break;
        case "5":
            $status_name = $text . ' Final Approval Pending';
            break;
        case "6":
            $status_name = $text . ' Rejected';
            break;
        case "7":
            $status_name = $text . ' Close';
            break;
        case "8":
            $status_name = $text . ' Inspection Pending';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}
function getApprovedOrRejected($status)
{
    switch ($status) {
        case 1:
            $status_name = 'Approved';
            break;
        case 2:
            $status_name = 'Rejected';
            break;
        default:
            $status_name = "Invalid status";
            break;
    }
    return $status_name;
}


function getAuthLoginContractorCompany($id)
{
    $data = DB::table('users')
        ->select('users.id', 'learning_material_registration_contractor_company.company_name')
        ->leftJoin('learning_material_registration_contractor_company', 'users.id', '=', 'learning_material_registration_contractor_company.users_auth_login_id')
        ->where('users.id', $id)
        ->where('users.trash', 'NO')
        ->first();
    return $data;
}

function DisplayReportableIncidentName($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Yes, investigation required';
            break;
        case "2":
            $status_name = 'No, investigation not required, send to Corrective Action Report(CAR)';
            break;
        case "3":
            $status_name = 'Incident notification is irrelevant';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayReportIncidentStatus($status)
{

    switch ($status) {

        case "1":
            $status_name = 'Incident Closed  - Required';
            break;
        case "2":
            $status_name = 'Incident Closed - Not Required';
            break;
        case "3":
            $status_name = 'Incident Closed - Irrevelant';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

if (!function_exists('getMultiUserName')) {
    function getMultiUserName($userid)
    {
        $userIds = explode(',', $userid);
        $users = DB::table('users')
            ->select('name', 'emp_id')
            ->whereIn('id', $userIds)
            ->where('trash', 'NO')
            ->get();
        $names = $users->map(function ($user) {
            return $user->name . ' - ' . $user->emp_id;
        });
        return $names->implode(', ');
    }
}

function getHazardType($type)
{

    switch ($type) {
        case "1":
            $status_name = 'Physical';
            break;
        case "2":
            $status_name = 'Chemical';
            break;
        case "3":
            $status_name = 'Biological';
            break;
        case "4":
            $status_name = 'Ergonomic';
            break;
        case "5":
            $status_name = 'Psychosocial';
            break;
        case "6":
            $status_name = 'Health';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

function DisplayInvestigationStatus($status)
{

    switch ($status) {
        case INCIDENT_INVESTIGATION_PENDING:
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Investigation Pending</span>';
            break;
        case INCIDENT_INVESTIGATION_REVIEW_PENDING:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Investigation Review Pending</span>';
            break;
        case INCIDENT_INVESTIGATION_REVIEWER_APPROVED:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Investigation Reviewer Approved</span>';
            break;
        case INCIDENT_INVESTIGATION_REVIEWER_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Investigation Reviewer Rejected</span>';
            break;
        case INCIDENT_INVESTIGATION_APPROVER_APPROVED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Investigation Approver Approved</span>';
            break;
        case INCIDENT_INVESTIGATION_APPROVER_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Investigation Approver Rejected</span>';
            break;
        case INCIDENT_INVESTIGATION_CAR_CLOSED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Incident CAR Closed and Investigation Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function postData($results = array(), $postval = '', $retunval = '')
{
    $results = (is_array($results) && $results != FALSE) ? (object) $results : $results;
    return ($results != FALSE && isset($results->$postval) && ($results->$postval != '')) ? $results->$postval : $retunval;
}
function classification($id)
{
    $IncidentInvestigation = DB::table('incident_master_incident_classification')
        ->select('classification_name')
        ->where('id', $id)
        ->first();
    return $IncidentInvestigation->classification_name;
}

function IncidentClassificationName($ids)
{
    $data = DB::table('incident_master_incident_classification')
        ->whereIn('id', $ids)
        ->pluck('classification_name')
        ->toArray();
    return $data;
}

function DisplayReportInvestigationStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = "Investigation Pending";
            break;
        case "2":
            $status_name = "Investigation Review Pending";
            break;
        case "3":
            $status_name = "Investigation Reviewer Approved";
            break;
        case "4":
            $status_name = "Investigation Reviewer Rejected";
            break;
        case "5":
            $status_name = "Investigation Approver Approved";
            break;
        case "6":
            $status_name = "Investigation Approver Rejected";
            break;
        case "7":
            $status_name = "Incident CAR Closed and Investigation Closed";
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}
if (!function_exists('getActname')) {

    function getActname($userid)
    {

        $actname = DB::table('legal_register_act_master')->select('act_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($actname == null) {
            return '';
        } else {
            return $actname->act_name;
        }
    }
}
function DisplayLegalregisterStatus($status)
{

    switch ($status) {
        case NO_COMPLIANCE_AVAILABLE:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">No Compliance Available</span>';
            break;
        case LEGAL_EVALUATED_PENDING:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Legal Evaluated Pending</span>';
            break;
        case LEGAL_EVALUATED_APPROVED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Legal Evaluated Approved</span>';
            break;
        case LEGAL_EVALUATED_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Legal Evaluated Reject</span>';
            break;
        case LEGAL_RECOMMENDED_APPROVED:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Legal Recommended Approved</span>';
            break;
        case LEGAL_RECOMMENDED_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Legal Recommended Reject</span>';
            break;
        case LEGAL_APPROVER_APPROVED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Legal Form-closed</span>';
            break;
        case LEGAL_APPROVER_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Legal approver Reject</span>';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function DisplayLegalregisterFormStatus($status)
{

    switch ($status) {

        case "1":
            $status_name = 'Legal Evaluated Pending';
            break;
        case "2":
            $status_name = 'Legal Evaluated Approved';
            break;
        case "3":
            $status_name = 'Legal Evaluated Reject';
            break;
        case "4":
            $status_name = 'Legal Recommended Approved';
            break;
        case "5":
            $status_name = 'Legal Recommended Reject';
            break;
        case "6":
            $status_name = 'Legal Form-closed';
            break;
        case "7":
            $status_name = 'Legal Approver Reject';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function isArrayNotEmptyRecursive($array)
{
    foreach ($array as $value) {
        if (is_array($value)) {
            if (isArrayNotEmptyRecursive($value)) {
                return true;
            }
        } elseif (!is_null($value) && $value !== '') {
            return true;
        }
    }
    return false;
}

function DisplayIncidentCARStatus($status)
{

    switch ($status) {
        case INCIDENT_CAR_PENDING:
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">CAR Pending</span>';
            break;
        case INCIDENT_CAR_RES_ACTION_PENDING:
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">Responsible Person Action Pending</span>';
            break;
        case INCIDENT_CAR_RES_ACCEPT:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Responsible Person Accepted</span>';
            break;
        case INCIDENT_CAR_RES_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Responsible Person Rejected</span>';
            break;
        case INCIDENT_CAR_FINAL_APPROVAL_PENDING:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Final Approval Pending</span>';
            break;
        case INCIDENT_CAR_FINAL_APPROVAL_APPROVED:
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Final Approver Approved - Closed</span>';
            break;
        case INCIDENT_CAR_FINAL_APPROVAL_REJECTED:
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Final Approver Rejected</span>';
            break;
        case INCIDENT_CAR_IRRELEVENT:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Irrelevent - Closed</span>';
            break;
        case INCIDENT_CAR_DUPLICATE:
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Duplicate - Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function DisplayIncidentCARReportStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'CAR Pending';
            break;
        case "2":
            $status_name = 'Responsible Person Action Pending';
            break;
        case "3":
            $status_name = 'Responsible Person Accepted';
            break;
        case "4":
            $status_name = 'Responsible Person Rejected';
            break;
        case "5":
            $status_name = 'Final Approval Pending';
            break;
        case "6":
            $status_name = 'Final Approver Approved - Closed';
            break;
        case "7":
            $status_name = 'Final Approver Rejected';
            break;
        case "8":
            $status_name = 'Irrelevent - Closed';
            break;
        case "9":
            $status_name = 'Duplicate - Closed';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function getAcceptStatus($status)
{
    switch ($status) {
        case "1":
            $status_name = 'Accept';
            break;
        case "2":
            $status_name = 'Irrelevent';
            break;
        case "3":
            $status_name = 'Duplicate';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function getIncidentCARType($status)
{
    switch ($status) {
        case "1":
            $status_name = 'From Incident Investigation';
            break;
        case "2":
            $status_name = 'From Incident Notification';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function DisplayLegalCARStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-warning" style="padding: 0.55em .4em;">CAR Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">Responsible Person Action Pending</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Responsible Person Accepted</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Responsible Person Rejected</span>';
            break;
        case "5":
            $status_name = '<span class="badge bg-info" style="padding: 0.55em .4em;">First Level Approval Pending</span>';
            break;
        case "6":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">First Level Approver Approved - Closed</span>';
            break;
        case "7":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">First Level Approver Rejected</span>';
            break;
        case "8":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Irrelevent - Closed</span>';
            break;
        case "9":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Duplicate - Closed</span>';
            break;

        default:
            $status_name = "";
            break;
    }
    return $status_name;
}
function getAuditRole($status)
{
    switch ($status) {
        case "1":
            $status_name = 'Auditor';
            break;
        case "2":
            $status_name = 'Observer';
            break;
        case "3":
            $status_name = 'Technical Expert';
            break;
        case "4":
            $status_name = 'Sub Coordinator';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

function DisplaylegalCARReportStatus($status)
{
    switch ($status) {
        case "1":
            $status_name = 'CAR Pending';
            break;
        case "2":
            $status_name = 'Responsible Person Action Pending';
            break;
        case "3":
            $status_name = 'Responsible Person Accepted';
            break;
        case "4":
            $status_name = 'Responsible Person Rejected';
            break;
        case "5":
            $status_name = 'First Level Approval Pending';
            break;
        case "6":
            $status_name = 'First Level Approver Approved - Closed';
            break;
        case "7":
            $status_name = 'First Level Approver Rejected';
            break;
        case "8":
            $status_name = 'Irrelevent - Closed';
            break;
        case "9":
            $status_name = 'Duplicate - Closed';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}
function getAcceptOrReject($status)
{
    switch ($status) {

        case "1":
            $status_name = 'Approved';
            break;
        case "2":
            $status_name = 'Rejected';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}



function DisplayFilterIncidentFormStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Investigation Review Pending';
            break;
        case "2":
            $status_name = 'Investigation Reviewer Approved';
            break;
        case "3":
            $status_name = 'Investigation Reviewer Rejected';
            break;
        case "4":
            $status_name = 'Investigation Approver Rejected';
            break;
        case "5":
            $status_name = 'Investigation Approved and Investigation Closed';
            break;
        case "6":
            $status_name = 'Irrelevent - Closed';
            break;
        case INCIDENT_INVESTIGATION_CAR_CLOSED:
            $status_name = 'Incident CAR Closed and Investigation Closed';
            break;
        case INCIDENT_NOTIFICATION_INCIDENT_CLOSED:
            $status_name = 'Incident Investigation Closed and Investigation Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

if (!function_exists('getApplicationName')) {

    function getApplicationName($departmentIds)
    {

        $departmentid = string_to_array($departmentIds);
        $application = array_to_string(Department::whereIn('id', $departmentid)->pluck('department_name')->toArray(), ", ");

        return $application;
    }
}

if (!function_exists('getChecklistSubtypeData')) {

    function getChecklistSubtypeData($subTypeId)
    {

        $data =  ChecklistSubTypeDataMaster::where('check_list_sub_type_name', $subTypeId)
            ->where('status', 1)
            ->get(['id', 'check_list_sub_type_data_name', 'guidence']);

        if ($data) {
            return $data;
        } else {
            return null;
        }
    }
}

if (!function_exists('getPositionnameByUserId')) {

    function getPositionnameByUserId($userid)
    {

        $position_details = User::select('position_id')->where('id', $userid)->first();

        $position = DB::table('master_position')->select('position_name')->where('id', $position_details->position_id)->where('trash', 'NO')->first();

        if ($position == null) {
            return '';
        } else {
            return $position->position_name;
        }
    }
}

if (!function_exists('getUserMobileNumber')) {

    function getUserMobileNumber($userid)
    {

        $user = DB::table('users')->select('mobile')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->mobile;
        }
    }
}

function getApproveOrReject($status)
{
    switch ($status) {

        case "1":
            $status_name = 'Accepted';
            break;
        case "2":
            $status_name = 'Rejected';
            break;
        default:
            $status_name = "";
            break;
    }
    return $status_name;
}

if (!function_exists('legalactfiles')) {
    function legalactfiles($id)
    {
        $legalactfiles = legalRegisterUploads::where('legal_register_act_form_id', $id)->get();
        return $legalactfiles;

        if ($legalactfiles == null) {
            return '';
        } else {
            return $legalactfiles;
        }
    }
}

if (!function_exists('getOhersFacilitiesTempDownloadUrl')) {
    function getOhersFacilitiesTempDownloadUrl($filePath)
    {
        if (strpos($filePath, '..') !== false) {
            abort(403, 'Unauthorized access');
        }

        $filename = basename($filePath);
        $actualPath = public_path('assets/admin/sample_upload/OthersFacilities/' . $filename);
        if (!File::exists($actualPath)) {
            abort(404, 'File not found.');
        }

        $expiryMinutes = (int) env('TEMP_URL_EXPIRY', 2);

        return URL::temporarySignedRoute(
            'download.othersfacilitiesmasterFile',

            now()->addMinutes($expiryMinutes),
            ['filename' => $filename]
        );
    }

    if (!function_exists('GetLegalEditStatus')) {

        function GetLegalEditStatus($id)
        {
            $data = LegalRegisterAct::where('id', $id)->first();
            if ($data) {
                $status = $data->act_status;
                if ($status == LEGAL_EVALUATED_REJECTED || $status == LEGAL_RECOMMENDED_REJECTED || $status == LEGAL_APPROVER_REJECTED) {
                    return true;
                } else {
                    return false;
                }
            }
            return false;
        }
    }

    if (!function_exists('GetLegalApprovalDetails')) {

        function GetLegalApprovalDetails($id, $status)
        {
            $data = LegalregisterStatusLog::where('legal_register_act_id', $id)->where('legal_status', $status)->orderBy('id', 'DESC')->first();
            if ($data) {
                return $data;
            }
            return false;
        }
    }
    if (!function_exists('GetLegalRegisterActUploads')) {

        function GetLegalRegisterActUploads($id)
        {
            $data = legalRegisterUploads::where('legal_register_act_form_id', $id)->where('status', 1)->where('trash', 'NO')->get();
            if ($data) {
                return $data;
            }
            return false;
        }
    }
    if (!function_exists('checkAuditor')) {

        function checkAuditor($issuer_id)
        {
            $id = Auth::id();
            if ($id == $issuer_id) {
                return true;
            }
            return false;
        }
    }

    function getOutcometypeNameByid($type)
    {

        switch ($type) {
            case "1":
                $status_name = 'Permanent Issue';
                break;
            case "2":
                $status_name = 'Non-Permanent Issue';
                break;
            case "3":
                $status_name = 'Fatality';
                break;
            default:
                $status_name = "";
                break;
        }

        return $status_name;
    }

    function getauditLocationType($type)
    {

        switch ($type) {
            case "1":
                $status_name = 'Audit';
                break;
            case "2":
                $status_name = 'Break';
                break;
            default:
                $status_name = "";
                break;
        }

        return $status_name;
    }
}


function DisplayAuditNCROFIStatus($status)
{

    switch ($status) {
        case "1":
            $status_name = '<span class="badge bg-primary" style="padding: 0.55em .4em;">Lead Auditor Review Pending</span>';
            break;
        case "2":
            $status_name = '<span class="badge bg-danger" style="padding: 0.55em .4em;">Lead Auditor Reject</span>';
            break;
        case "3":
            $status_name = '<span class="badge bg-secondary" style="padding: 0.55em .4em;">Auditee Review Pending</span>';
            break;
        case "4":
            $status_name = '<span class="badge bg-success" style="padding: 0.55em .4em;">Closed</span>';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}


function DisplayAuditNCROFIStatusApi($status)
{

    switch ($status) {
        case "1":
            $status_name = 'Lead Auditor Review Pending';
            break;
        case "2":
            $status_name = 'Lead Auditor Reject';
            break;
        case "3":
            $status_name = 'Auditee Review Pending';
            break;
        case "4":
            $status_name = 'Closed';
            break;
        default:
            $status_name = "";
            break;
    }

    return $status_name;
}

if (!function_exists('getAuditGroupName')) {

    function getAuditGroupName($groupId)
    {

        $user = DB::table('audit_groups')->select('group_name')->where('id', $groupId)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->group_name;
        }
    }
}
if (!function_exists('getAllAuditGroupName')) {

    function getAllAuditGroupName($groupIds)
    {
        $group_names = [];

        $groupIdArray = string_to_array($groupIds);

        foreach ($groupIdArray as $groupId) {
            $user = DB::table('audit_groups')->select('group_name')->where('id', $groupId)->where('trash', 'NO')->first();

            if ($user != null) {
                $group_names[] = $user->group_name;
            }
        }

        return array_to_string($group_names);
    }
}
if (!function_exists('getAllAuditStandardName')) {

    function getAllAuditStandardName($standardIds)
    {
        $standard_names = [];

        $StandardidsArray = string_to_array($standardIds);

        foreach ($StandardidsArray as $groupId) {
            $user = DB::table('audit_master_audit_standard')->select('standard_name')->where('id', $groupId)->where('trash', 'NO')->first();

            if ($user != null) {
                $standard_names[] = $user->standard_name;
            }
        }

        return array_to_string($standard_names);
    }
}
if (!function_exists('getAllPICName')) {

    function getAllPICName($ids)
    {
        $user_names = [];

        $groupIdArray = string_to_array($ids);

        foreach ($groupIdArray as $groupId) {
            $user = DB::table('users')->select('name')->where('id', $ids)->where('trash', 'NO')->first();

            if ($user != null) {
                $user_names[] = $user->name;
            }
        }

        return array_to_string($user_names);
    }
}

if (!function_exists('auditStatusUpdate')) {
    function auditStatusUpdate($id)
    {
        $audit_form_data = AuditeeForm::where('id', $id)->first();

        $update_ncr_ofi_details = [
            'updated_by' => Auth::id(),
            'report_status' => 4,
        ];
        $audit_ncr_ofi_details = AuditNCROFIType::where('id', $audit_form_data->audit_ncr_ofi_id)->update($update_ncr_ofi_details);
        $audit_ncr_datas = AuditeeForm::where('audit_ncr_id', $audit_form_data->audit_ncr_id)->get();
        $isauditReportPassed = $audit_ncr_datas->every(function ($item) {
            return $item->auditee_form_status == NCR_OFI_APPROVED;
        });

        if ($isauditReportPassed) {
            $update_array  = [
                'updated_by' => Auth::id(),
                'audit_ncr_status' => AUDIT_REPORT_CLOSED,
            ];
            $audit_report = AuditNCR::where('id', $audit_form_data->audit_ncr_id)->update($update_array);
            $audit_report = AuditNCR::where('id', $audit_form_data->audit_ncr_id)->first();

            $audit_reports = AuditNCR::where('audit_plan_id', $audit_report->audit_plan_id)->get();
            $isauditplanPassed = $audit_reports->every(function ($item) {
                return $item->audit_ncr_status == AUDIT_REPORT_CLOSED;
            });

            if ($isauditplanPassed) {
                $audit_planupdate_array = [
                    'updated_by' => Auth::id(),
                    'audit_plan_status' => 6,
                    'audit_plan_close' => AUDITEE_FORM_CLOSED,
                ];
                $audit_plan  = AuditPlan::where('id', $audit_report->audit_plan_id)->update($audit_planupdate_array);
            }
        }
    }
}
if (!function_exists('getAuditReport')) {

    function getAuditReport($standard)
    {

        $records = AuditNCROFIType::where('standard', $standard)
            ->where('status', 1)
            ->get();

        $form_type_1_count_open = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('report_status', '!=', 4)->count();
        $form_type_1_count_close = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('report_status', '=', 4)->count();
        $form_type_2_count_open = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('report_status', '!=', 4)->count();
        $form_type_2_count_close = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('report_status', '=', 4)->count();

        $rapid_rail_ncr_open = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('bu_id', RAPID_RAIL)->where('report_status', '!=', 4)->count();
        $rapid_rail_ncr_close = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('bu_id', RAPID_RAIL)->where('report_status', '=', 4)->count();
        $rapid_rail_ofi_close = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('bu_id', RAPID_RAIL)->where('report_status', '!=', 4)->count();
        $rapid_rail_ofi_open = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('bu_id', RAPID_RAIL)->where('report_status', '!=', 4)->count();

        $rapid_bus_ncr_open = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('bu_id', RAPID_BUS)->where('report_status', '!=', 4)->count();
        $rapid_bus_ncr_close = $records->where('audit_form_type', AUDIT_NCR_TYPE)->where('bu_id', RAPID_BUS)->where('report_status', '=', 4)->count();
        $rapid_bus_ofi_close = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('bu_id', RAPID_BUS)->where('report_status', '!=', 4)->count();
        $rapid_bus_ofi_open = $records->where('audit_form_type', AUDIT_OFI_TYPE)->where('bu_id', RAPID_BUS)->where('report_status', '!=', 4)->count();

        return [
            'standard_id' => $standard,
            'form_type_1_count_open' => $form_type_1_count_open,
            'form_type_1_count_close' => $form_type_1_count_close,
            'form_type_2_count_open' => $form_type_2_count_open,
            'form_type_2_count_close' => $form_type_2_count_close,

            'rapid_rail_ncr_open' => $rapid_rail_ncr_open,
            'rapid_rail_ncr_close' => $rapid_rail_ncr_close,
            'rapid_rail_ofi_close' => $rapid_rail_ofi_close,
            'rapid_rail_ofi_open' => $rapid_rail_ofi_open,

            'rapid_bus_ncr_open' => $rapid_bus_ncr_open,
            'rapid_bus_ncr_close' => $rapid_bus_ncr_close,
            'rapid_bus_ofi_close' => $rapid_bus_ofi_close,
            'rapid_bus_ofi_open' => $rapid_bus_ofi_open,

        ];
    }
}


function getAuditClause($id)
{

    $clause = DB::table('audit_master_audit_clause')
        ->select('clause_name')
        ->where('id', $id)
        ->first();

    if ($clause) {
        return $clause->clause_name;
    } else {
        return null;
    }
}

if (!function_exists('getRoleName')) {
    function getRoleName($roleId)
    {
        if (empty($roleId)) {
            return '-';
        }
        if (is_array($roleId)) {
            $userRole = $roleId;
        } else {
            $userRole = explode(',', $roleId);
        }
        $roles = DB::table('template_user_role')
            ->whereIn('id', $userRole)
            ->pluck('role_name')
            ->toArray();

        return !empty($roles) ? implode(', ', $roles) : '-';
    }
}


if (!function_exists('getAllClauseName')) {

    function getAllClauseName($groupIds)
    {
        $clause_names = [];

        $groupIdArray = string_to_array($groupIds);

        foreach ($groupIdArray as $groupId) {
            $user = DB::table('audit_master_audit_clause')->select('clause_name')->where('id', $groupId)->where('trash', 'NO')->first();

            if ($user != null) {
                $clause_names[] = $user->clause_name;
            }
        }

        return array_to_string($clause_names);
    }
}

if (!function_exists('getBusinessUnit_comma_sep')) {
    function getBusinessUnit_comma_sep($buString)
    {
        if (empty($buString)) {
            return '-';
        }

        $buIds = string_to_array($buString);

        $names = BusinessUnitManagement::whereIn('id', $buIds)
            ->pluck('businees_unit_name')
            ->toArray();

        return implode(', ', $names);
    }
}

function getWeatherEventType($id)
{

    $type = DB::table('incident_master_weather_during_event')
        ->select('weather_name')
        ->where('id', $id)
        ->first();

    if ($type) {
        return $type->weather_name;
    } else {
        return null;
    }
}



if (!function_exists('getObsStatus')) {

    function getObsStatus($userid)
    {

        $Obs_status = DB::table(OBS_MAN_STUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

        if ($Obs_status == null) {
            return '';
        } else {
            return $Obs_status->status_text;
        }
    }
}
if (!function_exists('getPolicyStatus')) {

    function getPolicyStatus($userid)
    {

        $Poli_status = DB::table(POLI_STS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

        if ($Poli_status == null) {
            return '';
        } else {
            return $Poli_status->status_text;
        }
    }
}


if (!function_exists('getCompanyname')) {

    function getCompanyname($userid)
    {

        $company_name = DB::table(COMP)->select('company_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($company_name == null) {
            return '';
        } else {
            return $company_name->company_name;
        }
    }
}

if (!function_exists('getLocationname')) {

    function getLocationname($userid)
    {

        $location_name = DB::table(LOC)->select('location_name')->where('id', $userid)->where('trash', 'NO')->first();
        if ($location_name == null) {
            return '';
        } else {
            return $location_name->location_name;
        }
    }
}

if (!function_exists('getEmgcyDisastername')) {

    function getEmgcyDisastername($disaster_id)
    {

        $disaster = DB::table(EMG_TYP_DISA)->select('typeof_disasters')->where('id', $disaster_id)->where('trash', 'NO')->first();
        if ($disaster == null) {
            return '';
        } else {
            return $disaster->typeof_disasters;
        }
    }
}

if (!function_exists('getPpe')) {

    function getPpe($ids = null)
    {
        if (!$ids) {
            return '-';
        }

        $ids = is_array($ids) ? $ids : explode(',', $ids);

        $ppeList = \DB::table('trng_ppe_master')
            ->whereIn('id', $ids)
            ->where('ppe_status', 1)
            ->pluck('ppe')
            ->toArray();

        return implode(', ', $ppeList);
    }
}




if (!function_exists('getMulEmpIds')) {
    function getMulEmpIds($roleid)
    {
        $Empautid = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->whereIn('user_role', $roleid)
            ->get();

        if (!$Empautid->isEmpty()) {
            return $Empautid->pluck('user_id')->toArray();
        }

        return [];
    }
}


if (!function_exists('getHiraEmpIds')) {
    function getHiraEmpIds($roleid,$project)
    {
        $Empautid = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->whereIn('user_role', $roleid)
            ->get();

        if (!$Empautid->isEmpty()) {
            return $Empautid->pluck('user_id')->toArray();
        }

        return [];
    }
}

 if (!function_exists('getAuditPlanStatus')) {

        function getAuditPlanStatus($userid)
        {

            $AuditPlan_status = DB::table(AUD_PLAN_STAUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($AuditPlan_status == null) {
                return '';
            } else {
                return $AuditPlan_status->status_text;
            }
        }
    }




if (!function_exists('getEmployeetype')) {

    function getEmployeetype($userid)
    {

        $user = DB::table(EMP_TYP)->select('employee_type')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->employee_type;
        }
    }
}

if (!function_exists('getEmployees')) {

    function getEmployees($departmentIds)
    {
        if (!is_array($departmentIds)) {
            if (str_contains($departmentIds, ',')) {
                $departmentIds = explode(',', $departmentIds);
            } else {
                $departmentIds = [$departmentIds];
            }
        }
        $decryptedIds = [];
        foreach ($departmentIds as $id) {
            $decrypted = decryptId($id);
            if ($decrypted !== false && $decrypted !== null) {
                $decryptedIds[] = $decrypted;
            }
        }
        if (empty($decryptedIds)) {
            return collect();
        }
        return DB::table(MAS_EMP)
            ->select('user_id', 'emp_name')
            ->whereIn('department', $decryptedIds)
            ->where('trash', 'NO')
            ->where('status', '2')
            ->get();
    }
}
// if (!function_exists('getEmployees')) {

//     function getEmployees($departmentIds)
//     {
//         $ROLE_SUPERADMIN = ROLE_SUPERADMIN;
//         $ROLE_ADMIN = ROLE_ADMIN;

//         $userRole = auth()->user()->role;
//         $company_id = auth()->user()->company_id;

//         if (!is_array($departmentIds)) {
//             if (str_contains($departmentIds, ',')) {
//                 $departmentIds = explode(',', $departmentIds);
//             } else {
//                 $departmentIds = [$departmentIds];
//             }
//         }

//         $decryptedIds = [];
//         foreach ($departmentIds as $id) {
//             $decrypted = decryptId($id);
//             if ($decrypted !== false && $decrypted !== null) {
//                 $decryptedIds[] = $decrypted;
//             }
//         }

//         if (empty($decryptedIds)) {
//             return collect();
//         }

//         $query = DB::table(MAS_EMP)
//             ->select('user_id', 'emp_name')
//             ->whereIn('department', $decryptedIds)
//             ->where('trash', 'NO')
//             ->where('status', '2');

//         // If NOT super admin or admin, filter by company
//         if (!in_array($userRole, [$ROLE_SUPERADMIN, $ROLE_ADMIN])) {
//             $query->where('company', $company_id);
//         }

//         return $query->get();
//     }
// }
if (!function_exists('getIncRepStatus')) {

    function getIncRepStatus($userid)
    {

        $IncReport_status = DB::table(INS_NOTIF_STA)->select('inc_form_status_name')->where('inc_notify_status_id', $userid)->where('trash', 'NO')->first();

        if ($IncReport_status == null) {
            return '';
        } else {
            return $IncReport_status->inc_form_status_name;
        }
    }
}



if (!function_exists('getUserdesignation')) {

    function getUserdesignation($userid)
    {
        $user = DB::table(DES)->select('designation_name')->where('id', $userid)->where('trash', 'NO')->first();
        if ($user == null) {
            return '';
        } else {
            return $user->designation_name;
        }
    }
}

if (!function_exists('getdesignationid')) {

    function getdesignationid($userid)
    {
        $user = DB::table(MAS_EMP)->select('designation')->where('user_id', $userid)->where('trash', 'NO')->first();
        if ($user == null) {
            return '';
        } else {
            return $user->designation;
        }
    }
}

if (!function_exists('getUsertableemail')) {

    function getUsertableemail(array $userIds)
    {
        $users = DB::table(USRS)
            ->whereIn('emp_id', $userIds)
            ->where('trash', 'NO')
            ->pluck('email')
            ->toArray();

        // dd($users);
        return $users;
    }
}

if (!function_exists('getemailbyrole')) {

    function getemailbyrole(array $userIds)
    {
        $users = DB::table(USRS)
            ->whereIn('role', $userIds)
            ->where('trash', 'NO')
            ->pluck('email','id')
            ->toArray();

        // dd($users);
        return $users;
    }
}


if (!function_exists('last_query')) {
    function last_query()
    {
        $queries = DB::getQueryLog();
        $lastQuery = end($queries);

        if (!$lastQuery) return null;

        return vsprintf(
            str_replace('?', "'%s'", $lastQuery['query']),
            $lastQuery['bindings']
        );
    }
}


if (!function_exists('getcontractoremail')) {

    function getcontractoremail($userid)
    {

        $contractor = DB::table(CONTOR)->select('cont_email_id')->where('id', $userid)->where('trash', 'NO')->first();
        if ($contractor == null) {
            return '';
        } else {
            return $contractor->cont_email_id;
        }
    }
}

if (!function_exists('getdesignationid')) {

    function getdesignationid($userid)
    {
        $user = DB::table(MAS_EMP)->select('designation')->where('user_id', $userid)->where('trash', 'NO')->first();
        if ($user == null) {
            return '';
        } else {
            return $user->designation;
        }
    }
}

if (!function_exists('getIncRepStatus')) {

    function getIncRepStatus($userid)
    {

        $IncReport_status = DB::table(INS_NOTIF_STA)->select('inc_form_status_name')->where('inc_notify_status_id', $userid)->where('trash', 'NO')->first();

        if ($IncReport_status == null) {
            return '';
        } else {
            return $IncReport_status->inc_form_status_name;
        }
    }
}
if (!function_exists('getVerifiers')) {
    function getVerifiers($verifier_role)
    {
        $employees = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('user_role', $verifier_role)
            ->get();

        if (!$employees->isEmpty()) {
            return $employees->toArray();
        }

        return [];
    }
}
if (!function_exists('getApprovers')) {
    function getApprovers($approver_role)
    {
        $employees = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('user_role', $approver_role)
            ->get();

        if (!$employees->isEmpty()) {
            return $employees->toArray();
        }

        return [];
    }
}
//  training Management
if (!function_exists('getinduction_designation')) {

    function getinduction_designation($id)
    {

        $designation = DB::table(TRNG_EMP_DESIG_MAS)->select('designation')->where('id', $id)->where('trash', 'NO')->first();

        if ($designation == null) {
            return '';
        } else {
            return $designation->designation;
        }
    }
if (!function_exists('getMachinename')) {

    function getMachinename($userid)
    {

        $machine_name = DB::table(MACH_MACHINE)->select('machine_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($machine_name == null) {
            return '';
        } else {
            return $machine_name->machine_name;
        }
    }
}
if (!function_exists('getMachinetype')) {

    function getMachinetype($userid)
    {

        $maintenance_type = DB::table(MACH_MAINT_TYP)->select('maintenance_type')->where('id', $userid)->where('trash', 'NO')->first();

        if ($maintenance_type == null) {
            return '';
        } else {
            return $maintenance_type->maintenance_type;
        }
    }

    if (!function_exists('getMachScheStatus')) {

    function getMachScheStatus($userid)
    {

        $Sche_status = DB::table(MACH_SCHE_STS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

        if ($Sche_status == null) {
            return '';
        } else {
            return $Sche_status->status_text;
        }
    }
}
if (!function_exists('getSparePart')) {

    function getSparePart($ids)
    {
        if (empty($ids)) {
            return '-';
        }

        // Normalize to array
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $names = DB::table(MACH_SPARE_PART)
            ->whereIn('id', $ids)
            ->where('trash', 'NO')
            ->pluck('sparepart_name')
            ->toArray();

        return !empty($names) ? implode(', ', $names) : '-';
    }
}
if (!function_exists('alertUnitDays')) {
    function alertUnitDays($type): int
    {
        return [
            1 => 1,     // Days
            2 => 7,     // Week
            3 => 30,    // Month
            4 => 365,   // Year
        ][(int)$type] ?? 0;
    }
}

if (!function_exists('getpolicytype')) {

    function getpolicytype($userid)
    {

        $policy_type = DB::table(POLI_TYP)->select('policy_type')->where('id', $userid)->where('trash', 'NO')->first();

        if ($policy_type == null) {
            return '';
        } else {
            return $policy_type->policy_type;
        }
    }
}

if (!function_exists('getpolcat')) {

    function getpolcat($userid)
    {

        $category = DB::table(POLI_CAT)->select('category')->where('id', $userid)->where('trash', 'NO')->first();

        if ($category == null) {
            return '';
        } else {
            return $category->category;
        }
    }
}

if (!function_exists('getpolname')) {

    function getpolname($userid)
    {

        $polname = DB::table(POLI_MAIN)->select('policy_name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($polname == null) {
            return '';
        } else {
            return $polname->policy_name;
        }
    }
}
if (!function_exists('getpolversion')) {

    function getpolversion($userid)
    {

        $version = DB::table(POLI_VERS)->select('version')->where('id', $userid)->where('trash', 'NO')->first();

        if ($version == null) {
            return '';
        } else {
            return $version->version;
        }
    }
}
}
    if (!function_exists('getAuditReportStatus')) {

        function getAuditReportStatus($userid)
        {

            $AuditReport_status = DB::table(AUD_STAUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($AuditReport_status == null) {
                return '';
            } else {
                return $AuditReport_status->status_text;
            }
        }
    }
}

if (!function_exists('getMulUserRoleIds')) {
    function getMulUserRoleIds($userid)
    {
        $userroleid = DB::table(USRS)
            ->where('status', 1)
            ->where('trash', 'NO')
            ->whereIn('id', $userid)
            ->get();

        if (!$userroleid->isEmpty()) {
            return $userroleid->pluck('role')->toArray();
        }

        return [];
    }
}
 if (!function_exists('getAuditTypename')) {

        function getAuditTypename($userid)
        {

            $audit_type = DB::table(MAS_AUD_TYP)->select('audit_type')->where('audit_id', $userid)->where('trash', 'NO')->first();
            if ($audit_type == null) {
                return '';
            } else {
                return $audit_type->audit_type;
            }
        }
    }
     if (!function_exists('getAuditAtarStatus')) {

        function getAuditAtarStatus($userid)
        {

            $AuditReport_status = DB::table(AUD_ATAR_STAUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($AuditReport_status == null) {
                return '';
            } else {
                return $AuditReport_status->status_text;
            }
        }
    }

    if (!function_exists('getLegalCompplianceStatus')) {

        function getAtarStatus($userid)
        {

            $legal_compliance_status = DB::table(LEG_STUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($legal_compliance_status == null) {
                return '';
            } else {
                return $legal_compliance_status->status_text;
            }
        }
    }

     if (!function_exists('getDocStatus')) {

        function getDocStatus($userid)
        {

            $Doc_status = DB::table(DOC_MAIN_STUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($Doc_status == null) {
                return '';
            } else {
                return $Doc_status->status_text;
            }
        }
    }


    function getAtarNumberHiratar(string $module, string $locName, int $locationId): string
{
    $maxId = DB::table('hira_atar_flow')
        ->where('atar_location_id', $locationId)
        // ->whereNull('deleted_at') // if soft delete column exists
        ->max('atar_auto_id');

    $nextId = ($maxId ?? 0) + 1;

    $serial = str_pad($nextId, 4, '0', STR_PAD_LEFT);
    $year = now()->format('y');

    return "{$module}-{$locName}-{$year}-{$serial}";
}

         if (!function_exists('getModule')) {

        function getModule($moduleid)
        {

            $modulename = DB::table(MODULES)->select('module_name')->where('id', $moduleid)->where('trash', 'NO')->first();

            if ($modulename == null) {
                return '';
            } else {
                return $modulename->module_name;
            }
        }
    }
     if (!function_exists('getAssStatus')) {

        function getAssStatus($userid)
        {

            $Doc_status = DB::table(DOC_ASS_STUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($Doc_status == null) {
                return '';
            } else {
                return $Doc_status->status_text;
            }
        }
    }



     if (!function_exists('getMeetingTaskStatus')) {

        function getMeetingTaskStatus($userid)
        {

            $Meetingtask_status = DB::table(TASK_STUS)->select('status_text')->where('status_id', $userid)->where('trash', 'NO')->first();

            if ($Meetingtask_status == null) {
                return '';
            } else {
                return $Meetingtask_status->status_text;
            }
        }
    }
    if (!function_exists('getinductionempdetails')) {

        function getinductionempdetails($id)
        {
            $query = DB::table(TRNG_IND_EMP_MAS)
                ->select('id', 'employee_name')
                ->whereIn('designation', $id)
                ->where('trash', 'NO');
            return $query->get();
        }
    }

if (!function_exists('getemployeesuserid')) {

    function getemployeesuserid($id)
    {
        $query = DB::table(MAS_EMP)
            ->select('*')
            ->whereIn('user_id', $id)
            ->where('trash', 'NO');
        return $query->get();
    }
}

if (!function_exists('getdesiEmployee')) {

    function getdesiEmployee($desiid)
    {
        $query = DB::table(MAS_EMP)->select('user_id', 'emp_name')->whereIn('designation', $desiid)->where('trash', 'NO');
        return $query->get();
    }
}
if (!function_exists('getEmployeedata')) {
    if (!function_exists('getEmployeedata')) {

        function getEmployeedata($employeeid)
        {
            return DB::table(MAS_EMP . ' as emp')
                ->leftJoin(DES . ' as des', 'des.id', '=', 'emp.designation')
                ->where('emp.user_id', $employeeid)
                ->where('emp.trash', 'NO')
                ->select(
                    'emp.*',
                    'des.designation_name as designation_name'
                )
                ->first();
        }
    }
}
// hira management

if (!function_exists('getHiraVerifier')) {
    function getHiraVerifier($company)
    {
        $Empautid = DB::table(MAS_EMP)
            ->where('status', 2)
            ->where('trash', 'NO')
            ->where('company', $company)
            ->whereIn('user_role', 6)
            ->get();

        if (!$Empautid->isEmpty()) {
            return $Empautid->pluck('user_id')->toArray();
        }

        return [];
    }


if (!function_exists('getLastQuery')) {

    function getLastQuery($query = null)
    {
        if ($query) {
            $sql = $query->toSql();
            $bindings = $query->getBindings();
        } else {
            $log = \DB::getQueryLog();
            $last = end($log);

            if (!$last) {
                return null;
            }

            $sql = $last['query'];
            $bindings = $last['bindings'];
        }

        $fullSql = vsprintf(
            str_replace('?', '%s', $sql),
            collect($bindings)->map(function ($binding) {
                if (is_numeric($binding)) {
                    return $binding;
                }
                return "'" . addslashes($binding) . "'";
            })->toArray()
        );

        return $fullSql;
    }
}
if (!function_exists('getLCAProductname')) {

    function getLCAProductname($userid)
    {

        $product_name = DB::table(CAR_LCA_PRO_MAS)->select('product')->where('id', $userid)->where('trash', 'NO')->first();

        if ($product_name == null) {
            return '';
        } else {
            return $product_name->product;
        }
    }
}
if (!function_exists('getLCAUomname')) {

    function getLCAUomname($userid)
    {

        $uom_name = DB::table(CAR_LCA_UOM_MAS)->select('uom')->where('id', $userid)->where('trash', 'NO')->first();

        if ($uom_name == null) {
            return '';
        } else {
            return $uom_name->uom;
        }
    }
}

if (!function_exists('getCarbonUomname')) {

    function getCarbonUomname($userid)
    {

        $uom_name = DB::table(CAR_UOM_MAS)->select('uom')->where('id', $userid)->where('trash', 'NO')->first();

        if ($uom_name == null) {
            return '';
        } else {
            return $uom_name->uom;
        }
    }
}
if (!function_exists('getFinancialYear')) {
    function getFinancialYear($year)
    {
        if (!$year) return '';

        $startYear = (int) $year;
        $endYear = substr($startYear + 1, -2);

        return 'FY ' . $startYear . '-' . $endYear;
    }
}
}

