<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

use Laravel\Passport\Passport;

use App\Models\Language;
use App\Models\UserRole;
use App\Models\Notification;
use App\Models\NotificationLog;

use App\Enums\Calendar;
use App\Models\Admin\UAUC\UAUCForm;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Schema::defaultStringLength(255);
        Paginator::useBootstrap();

        $this->app->singleton('month', function () {
            return  Calendar::MONTHS;
        });
        $this->app->singleton('month_short', function () {
            return  Calendar::SHORT_MONTHS;
        });
        $this->app->singleton('day', function () {
            return  Calendar::DAYS;
        });
        $this->app->singleton('day_short', function () {
            return  Calendar::SHORT_DAYS;
        });



        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        defined('DAYS') or define('DAYS', $days);

        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        defined('SHORT_DAYS') or define('SHORT_DAYS', $days);

        $days = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        defined('MONTH') or define('MONTH', $days);

        $days =  ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        defined('SHORT_MONTH') or define('SHORT_MONTH', $days);

        defined('ADD_DATE') or define('ADD_DATE', 1);
        defined('ADD_MONTH') or define('ADD_MONTH', 2);
        defined('ADD_YEAR') or define('ADD_YEAR', 3);

        defined('MENU') or define('MENU', 'template_left_menu');

        //Permissions
        defined('ROLE_SUPERADMIN') or define('ROLE_SUPERADMIN', 1);
        defined('ROLE_NORMALUSER') or define('ROLE_NORMALUSER', 2);
        defined('ROLE_VERIFIER') or define('ROLE_VERIFIER', 3);
        defined('ROLE_ADMIN') or define('ROLE_ADMIN', 4);
        defined('ROLE_APPROVAL') or define('ROLE_APPROVAL', 5);
        defined('ROLE_DEPT_HEAD') or define('ROLE_DEPT_HEAD', 6);
        defined('ROLE_REVIEWER') or define('ROLE_REVIEWER', 7);
        defined('ROLE_CONTRACTOR') or define('ROLE_CONTRACTOR', 8);

        defined('COMP') or define('COMP', 'company_management');
        defined('LOC') or define('LOC', 'masters_location');
        defined('UNT') or define('UNT', 'masters_unit');
        defined('DEPT') or define('DEPT', 'masters_department');
        defined('DES') or define('DES', 'masters_designation');
        defined('PRO') or define('PRO', 'masters_project');
        defined('USR_ROLE') or define('USR_ROLE', 'template_user_role');
        defined('USRS') or define('USRS', 'users');
        defined('NOTI') or define('NOTI', 'template_notification');
        defined('NOTI_LOG') or define('NOTI_LOG', 'template_notification_log');
        defined('USER_TRCK') or define('USER_TRCK', 'template_user_tracking');
        defined('LANG') or define('LANG', 'template_language');
        defined('ADM_UPD_LOG') or define('ADM_UPD_LOG', 'template_admin_upload_log');
        defined('UPLD_LOG_TYPE') or define('UPLD_LOG_TYPE', 'template_admin_upload_log_type');
        defined('UPLD_ERR_LOG') or define('UPLD_ERR_LOG', 'template_admin_upload_log_error');
        defined('USR_FCM') or define('USR_FCM', 'users_fcm_token');
        defined('ROLE_PERM') or define('ROLE_PERM', 'master_role_permission');
        defined('USR_TYP') or define('USR_TYP', 'user_type');
        defined('MODULES') or define('MODULES', 'modules');
        defined('MAS_ZONE') or define('MAS_ZONE', 'master_zone');
        defined('TABL_CANST') or define('TABL_CANST', 'template_constants');


        $Permission = [
            'view_supadmin' => [1, 4], //sup,admin
            'view_ad' => [4], // admin
            'view_assigner' => [5, 4, 1], //auditee,auditor
            'dept_head' => [6], // Department Head
            'listadd' => [1, 2, 3, 4, 5, 7],
            'view_filter' => [1, 2, 3, 4, 5, 7],
            'approve_final' => [5],

            'fix' => [2], // Normal User
            'verifier' => [3], // Verifier
            'approve' => [5], //approver
            'reviewer' => [7], //Reviewer

            //Log
            'view_approval_log' => [3, 4, 5, 7],
            'view_approve_final_log' =>  [3, 4, 5, 7],
            'view_action_log' =>  [3, 4, 5, 7],

        ];
        defined('PERMIS') or define('PERMIS', $Permission);


        $PTWMasterPermission = [
            'view_supadmin' => [1, 4],
            'view_ad' => [4],
            'view_assigner' => [5, 4, 1], //auditee,auditor
            'dept_head' => [6],
            'listadd' => [1, 2, 3, 4, 5, 7],
            'view_filter' => [1, 2, 3, 4, 5, 7],

            'fix' => [3],
            'approve' => [3],
            'approve_final' => [5],

            //Log
            'view_approval_log' => [3, 4, 5, 7],
            'view_approve_final_log' =>  [3, 4, 5, 7],
            'view_action_log' =>  [3, 4, 5, 7],

            'reviewer' => [7],

        ];
        defined('PTWMASTPERMIS') or define('PTWMASTPERMIS', $PTWMasterPermission);
        $IncidentPermission = [
            'view_supadmin' => [1],
            'view_ad' => [4],
            'view_assigner' => [2, 4, 1],
            'dept_head' => [6],
            'listadd' => [1, 2, 3, 4, 5, 7],
            'view_filter' => [1, 2, 3, 4, 5, 7],

            'fix' => [3],
            'approve' => [5], //approver
            'verifier' => [3], //verifier
            'approve_final' => [8], //EPC E&S Manager

            //Log
            'view_approval_log' => [2, 6, 7, 8],
            'view_approve_final_log' =>  [2, 6, 7, 8],
            'view_action_log' =>  [2, 6, 7, 8],
            'reviewer' =>  [7],

        ];

        $DocumentPermission = [
            'view_supadmin' => [1],
            'view_ad' => [4],
            'listadd' => [1, 2, 3, 4, 5, 7],
            'view_filter' => [1, 2, 3, 4, 5, 7],
            'verifier' => [3], // Verifier
            'approve' => [5], //approver
            'reviewer' => [7], //Reviewer
        ];

        defined('DOCPERM') or define('DOCPERM', $DocumentPermission);


        defined('INCPERM') or define('INCPERM', $IncidentPermission);



        //Employee
        defined('MAS_EMP') or define('MAS_EMP', 'master_employee');
        defined('EMP_TYP') or define('EMP_TYP', 'employee_type');

        //Observation
        defined('OBS_MAIN') or define('OBS_MAIN', 'obs_main_flow');
        defined('OBS_IMG') or define('OBS_IMG', 'obs_image_upload');
        defined('OBS_ACT_LOG') or define('OBS_ACT_LOG', 'obs_action_taken_log');
        defined('OBS_APP_ESC') or define('OBS_APP_ESC', 'obs_approval_escalation_log');
        defined('MAS_HSE') or define('MAS_HSE', 'master_hse_activities');
        defined('MAS_HSE_CAT') or define('MAS_HSE_CAT', 'master_hse_category');
        defined('OBS_ESC_LOG') or define('OBS_ESC_LOG', 'obs_escalation_log');
        defined('OBS_RSK_LOG') or define('OBS_RSK_LOG', 'obs_risk_log');
        defined('OBS_MAN_STUS') or define('OBS_MAN_STUS', 'obs_main_status');
        defined('SAFE_OBS') or define('SAFE_OBS', '3');
        defined('HSSE_APPR') or define('HSSE_APPR', '9');



        // Incident Management
        defined('MAS_EVN_RELT') or define('MAS_EVN_RELT', 'incident_event_relate_master');
        defined('MAS_EVN_TYP') or define('MAS_EVN_TYP', 'incident_event_type_master');
        defined('MAIN_INS_NOTIF') or define('MAIN_INS_NOTIF', 'incident_notification_details');
        defined('INS_NOTIF_PERS') or define('INS_NOTIF_PERS', 'incident_notify_person_details');
        defined('INS_NOTIF_ATTAC') or define('INS_NOTIF_ATTAC', 'incident_notify_attachment');
        defined('INS_INVES_TEAM') or define('INS_INVES_TEAM', 'incident_investigation_team');
        defined('INS_INVESTIGATION') or define('INS_INVESTIGATION', 'incident_investigation');
        defined('INS_NOTIF_STA') or define('INS_NOTIF_STA', 'incident_notification_status_master');
        defined('INS_BODY_PART') or define('INS_BODY_PART', 'incident_body_parts_details');
        defined('INS_ACT_AUD') or define('INS_ACT_AUD', 'incident_active_audits');
        defined('INS_NOTY_CONTR') or define('INS_NOTY_CONTR', 'incident_notify_personcon_details');
        defined('INS_CLS') or define('INS_CLS', 'incident_classfication_master');
        defined('INS_HIS') or define('INS_HIS', 'incident_notification_details_history');
        defined('INS_SUP') or define('INS_SUP', 'incident_supervisor_superior_detail');
        defined('INS_ASS') or define('INS_ASS', 'incident_invest_asset_detail');
        defined('INS_INT') or define('INS_INT', 'incident_invest_interviewed_detail');
        defined('INS_INT_CO') or define('INS_INT_CO', 'incident_invest_interviewedcon_detail');
        defined('INS_ACT_PLA') or define('INS_ACT_PLA', 'incident_action_plan');
        defined('INS_CIR') or define('INS_CIR', 'incident_circumstance_info');
        defined('INS_ATT') or define('INS_ATT', 'incident_invest_attachment');
        defined('INV_APP_LOG') or define('INV_APP_LOG', 'investigation_approval_log');

        defined('INS_EMP_TOE') or define('INS_EMP_TOE', 'inc_report_employees');
        defined('INS_CONTR_TOE') or define('INS_CONTR_TOE', 'inc_report_contractors');
        defined('INS_INV_BDY_PRTS') or define('INS_INV_BDY_PRTS', 'incident_investigation_body_parts_details');
        defined('INVIST_EMP_TOE') or define('INVIST_EMP_TOE', 'invist_report_employees');
        defined('INVIST_CON_TOE') or define('INVIST_CON_TOE', 'invest_report_contractors');

        defined('ATAR_MAIN') or define('ATAR_MAIN', 'atar_main_flow');
        defined('ATAR_IMG') or define('ATAR_IMG', 'atar_incident_image_upload');
        defined('ATAR_STAT') or define('ATAR_STAT', 'atar_incident_main_status');
        defined('ATAR_ESL') or define('ATAR_ESL', 'atar_incident_escalation_log');
        defined('ATAR_APP_ESL') or define('ATAR_APP_ESL', 'atar_ca_approval_log');
        defined('ATAR_CA_INC_ACT_LOG') or define('ATAR_CA_INC_ACT_LOG', 'atar_incident_action_taken_log');

        defined('BODY_PARTS') or define('BODY_PARTS', 'human_body_parts');
        defined('FISHBONE') or define('FISHBONE', 'incident_fishboan');


        // Project Management
        defined('PRO_TAS') or define('PRO_TAS', 'project_task');
        defined('PRO_EMP') or define('PRO_EMP', 'project_employees');
        defined('PROJECTS') or define('PROJECTS', 'projects');
        defined('PROJECT_STATUS') or define('PROJECT_STATUS', 'project_status');
        defined('TASK_CA_ACT_LOG') or define('TASK_CA_ACT_LOG', 'project_task_log');
        defined('PRO_TAS_UPL') or define('PRO_TAS_UPL', 'project_task_upload');
        defined('TASK_STUS') or define('TASK_STUS', 'task_main_status');

        // meeting and task
        defined('MEET_TASK') or define('MEET_TASK', 'safety_meeting_task');
        defined('SAFETY_MEET') or define('SAFETY_MEET', 'safety_meeting');
        defined('TRA_STAS') or define('TRA_STAS', 'training_main_status');
        defined('MEET_EMP') or define('MEET_EMP', 'meeting_employee');
        defined('MEET_EVENT') or define('MEET_EVENT', 'safety_meeting_event');
        defined('MEET_TASK_IMAGE') or define('MEET_TASK_IMAGE', 'task_image_upload');
        defined('TASK_APP_LOG') or define('TASK_APP_LOG', 'task_approval_escalation_log');
        defined('TASK_CA_LOG') or define('TASK_CA_LOG', 'task_action_taken_log');

        // Waste Management System


        defined('WAS_LIST_MAIN_FLOW') or define('WAS_LIST_MAIN_FLOW', 'was_disposal_list_main_flow');
        defined('WAS_CAT_MAS') or define('WAS_CAT_MAS', 'was_main_category_master');
        defined('WAS_TYP_MAS') or define('WAS_TYP_MAS', 'was_waste_type_master');
        defined('WAS_SUB_CAT_MAS') or define('WAS_SUB_CAT_MAS', 'was_sub_category_master');
        defined('WAS_VEN_MAIN_FLOW') or define('WAS_VEN_MAIN_FLOW', 'was_vendor_main_flow');
        defined('WAS_REP_MAIN_FLOW') or define('WAS_REP_MAIN_FLOW', 'was_disposal_report_main_flow');
        defined('WAS_UOM_MAS') or define('WAS_UOM_MAS', 'was_uom_master');
        // Legal Management
        defined('LEG_TYP_MAS') or define('LEG_TYP_MAS', 'hmp_legal_type_master');
        defined('LEG_IMG') or define('LEG_IMG', 'atar_image_upload_legal');
        defined('LEG_MAIN_FLOW') or define('LEG_MAIN_FLOW', 'atar_main_flow_legal');
        defined('LEG_COM_ACT') or define('LEG_COM_ACT', 'legal_compliance_action_taken_log');
        defined('LEG_APP_ESC') or define('LEG_APP_ESC', 'atar_approval_escalation_log_legal');
        defined('LEG_ESC_LOG') or define('LEG_ESC_LOG', 'atar_escalation_log_legal');
        defined('LEG_STUS') or define('LEG_STUS', 'atar_main_status_legal');
        // Audit Management
        defined('MAS_AUD_TYP') or define('MAS_AUD_TYP', 'master_audit_type');
        defined('AUD_MAIN_FLOW') or define('AUD_MAIN_FLOW', 'audit_main_flow');
        defined('AUD_PLAN') or define('AUD_PLAN', 'audit_plan');
        defined('AUD_STAUS') or define('AUD_STAUS', 'audit_plan_status');
        defined('AUD_PLAN_STAUS') or define('AUD_PLAN_STAUS', 'audit_status');
        defined('AUD_APPRO_LOG') or define('AUD_APPRO_LOG', 'audit_approval_log');
        defined('AUD_CA') or define('AUD_CA', 'audit_ca');
        defined('AUD_RESCHE_LOG') or define('AUD_RESCHE_LOG', 'audit_reschedule_log');
        defined('AUD_ATAR_STAUS') or define('AUD_ATAR_STAUS', 'atar_main_status');
        defined('AUD_CA_LOG') or define('AUD_CA_LOG', 'audit_ca_approval_log');
        defined('AUD_REP_ESC_LOG') or define('AUD_REP_ESC_LOG', 'audit_report_approval_escalation_log');
        defined('AUD_OTH_DET') or define('AUD_OTH_DET', 'audit_other_details');
        defined('ATAR_IMG_UPL') or define('ATAR_IMG_UPL', 'audit_image_upload');
        defined('ATAR_CA_ACT_LOG') or define('ATAR_CA_ACT_LOG', 'audit_action_taken_log');

        //Machinery Management

        defined('MACH_MAINT_TYP') or define('MACH_MAINT_TYP', 'machinary_maintenance_type_master');
        defined('MACH_SPARE_PART') or define('MACH_SPARE_PART', 'machinary_spareparts_master');
        defined('MACH_SUP_MAS') or define('MACH_SUP_MAS', 'machinery_supplier_master');
        defined('MACH_IMG') or define('MACH_IMG', 'mac_image_upload');
        defined('MACH_MACHINE') or define('MACH_MACHINE', 'machinery_master');
        defined('MACH_SCHE') or define('MACH_SCHE', 'machinery_schedule');
        defined('MACH_SCHE_REP') or define('MACH_SCHE_REP', 'mach_schedule_report');
        defined('MACH_SCHE_STS') or define('MACH_SCHE_STS', 'mach_sche_main_status');
        defined('MACH_SCHE_LOG') or define('MACH_SCHE_LOG', 'sche_approval_log');

        //Policy Management
        defined('POLI_CAT') or define('POLI_CAT', 'policy_category_master');
        defined('POLI_TYP') or define('POLI_TYP', 'policy_type_master');
        defined('POLI_VERS') or define('POLI_VERS', 'policy_version_master');
        defined('POLI_MAIN') or define('POLI_MAIN', 'policy_main_table');
        defined('POLI_REF_UPL') or define('POLI_REF_UPL', 'policy_ref_image_upload');
        defined('POLI_VER_UPL') or define('POLI_VER_UPL', 'policy_versi_image_upload');
        defined('POLI_APP_LOG') or define('POLI_APP_LOG', 'policy_approval_log');
        defined('POLI_STS') or define('POLI_STS', 'policy_main_status');
        defined('POLI_ASSIGN') or define('POLI_ASSIGN', 'policy_assign_table');
        // defined('ASS_STUS') or define('ASS_STUS', 'document_assign_status');


        // Safety Management
        // Master's
        defined('PPE_CAT') or define('PPE_CAT', 'ppe_category_master');
        defined('PPE_SUBCAT') or define('PPE_SUBCAT', 'ppe_subcategory_master');
        defined('PPE_EQUIP') or define('PPE_EQUIP', 'ppe_equipment_master');
        defined('PPE_SUP') or define('PPE_SUP', 'ppe_supplier_master');
        // Main Flow
        defined('STOCK_DETAILS') or define('STOCK_DETAILS', 'ppe_stock_details');
        defined('EQ_DETAILS') or define('EQ_DETAILS', 'ppe_equipment_details');
        defined('ISSUE_DETAILS') or define('ISSUE_DETAILS', 'ppe_equipment_issue');
        defined('RETURN_DETAILS') or define('RETURN_DETAILS', 'ppe_equipment_return');


        //Manage Document
        defined('DOC_IMG_UPLD') or define('DOC_IMG_UPLD', 'document_image_upload');
        defined('DOC_MAIN_FLOW') or define('DOC_MAIN_FLOW', 'doc_assign_main_flow');
        defined('DOC_APPR_LOG') or define('DOC_APPR_LOG', 'doc_approval_log');
        defined('DOCMT_MAIN_FLOW') or define('DOCMT_MAIN_FLOW', 'doc_document_main_flow');
        defined('DOC_TYP_MAS') or define('DOC_TYP_MAS', 'doc_document_type_master');
        defined('DOC_MAIN_STUS') or define('DOC_MAIN_STUS', 'document_main_status');
        defined('DOC_ASS_STUS') or define('DOC_ASS_STUS', 'document_assign_status');


        // chemical Management

        // Master's
        defined('CHE_CAT') or define('CHE_CAT', 'chem_category_master');
        defined('CHE_SUBCAT') or define('CHE_SUBCAT', 'chem_subcategory_master');
        defined('CHE_CHEM') or define('CHE_CHEM', 'chemical_master');
        defined('CHE_SUP') or define('CHE_SUP', 'chem_supplier_master');

        // Main Flow
        defined('STK_DETAILS') or define('STK_DETAILS', 'chem_stock_details');
        defined('CHE_DETAILS') or define('CHE_DETAILS', 'chemical_details');
        defined('CHE_ISSUE_DETAILS') or define('CHE_ISSUE_DETAILS', 'chemical_issue');
        defined('CHE_RETURN_DETAILS') or define('CHE_RETURN_DETAILS', 'chemical_return');

        //Inspection
        defined('INS_CAT') or define('INS_CAT', 'master_insp_category');
        defined('INS_SUB_CAT') or define('INS_SUB_CAT', 'master_insp_subcategory');
        defined('INS_MON_FLO') or define('INS_MON_FLO', 'insp_monthly_main_flow');
        defined('MAS_INS_SUBCAT') or define('MAS_INS_SUBCAT', 'master_insp_subcategorydata');

        $monthly_status = [
            '0' => 'Yes',
            '1' => 'No',
        ];
        defined('MONTH_STATUS') or define('MONTH_STATUS', $monthly_status);

        defined('INS_MON_ACT_LOG') or define('INS_MON_ACT_LOG', 'insp_monthly_action_taken_log_flow');
        defined('INS_MON_APP_LOG') or define('INS_MON_APP_LOG', 'insp_monthly_approval_escalation_log_flow');
        defined('INS_MON_ESC_LOG') or define('INS_MON_ESC_LOG', 'insp_monthly_escalation_log_flow');
        defined('INS_MON_IMG_UPL') or define('INS_MON_IMG_UPL', 'insp_monthly_image_upload_flow');
        defined('INS_MON_ITEMS') or define('INS_MON_ITEMS', 'insp_monthly_items_main_flow');
        defined('INS_MON_STATUS') or define('INS_MON_STATUS', 'insp_monthly_main_status_flow');
        defined('INS_MON_RISK') or define('INS_MON_RISK', 'insp_monthly_risk_log_flow');
        defined('MAS_PROJ') or define('MAS_PROJ', 'master_project');

        //PTW MASTERS
        defined('PTW_CAT') or define('PTW_CAT', 'excavation_category_master');
        defined('PTW_SUB_CAT') or define('PTW_SUB_CAT', 'excavation_subcategorydata_master');
        defined('PTW_GTP') or define('PTW_GTP', 'ptw_gwp_master');
        defined('PTW_HWP') or define('PTW_HWP', 'ptw_hwp_master');
        defined('PTW_HIWT') or define('PTW_HIWT', 'ptw_hiwp_master');
        defined('PTW_LWT') or define('PTW_LWT', 'ptw_lwp_master');
        defined('PTW_HIRA') or define('PTW_HIRA', 'ptw_hira_master');
        defined('PTW_HIRA_LOG') or define('PTW_HIRA_LOG', 'ptw_hira_approval_esc_log');
        //PTW GENERAL
        defined('PTW_GENERAL_FLOW_SEE') or define('PTW_GENERAL_FLOW_SEE', 'ptw_general_main_flow');
        defined('PTW_GENERAL_ITEMS') or define('PTW_GENERAL_ITEMS', 'ptw_general_items_main_flow');
        defined('PTW_GEN_IMG') or define('PTW_GEN_IMG', 'ptw_general_image_upload_flow');
        defined('PTW_GEN_IMG_OTH') or define('PTW_GEN_IMG_OTH', 'ptw_general_image_upload_others');
        defined('PTW_GEN_APP') or define('PTW_GEN_APP', 'ptw_general_approval_esc_log');
        defined('PTW_GEN_IMG_APP') or define('PTW_GEN_IMG_APP', 'ptw_general_image_upload_approval');
        //PTW HOT
        defined('PTW_HOT_FLOW_SEE') or define('PTW_HOT_FLOW_SEE', 'ptw_hot_main_flow');
        defined('PTW_HOT_ITEMS') or define('PTW_HOT_ITEMS', 'ptw_hot_items_main_flow');
        defined('PTW_HOT_IMG') or define('PTW_HOT_IMG', 'ptw_hot_image_upload_flow');
        defined('PTW_HOT_IMG_OTH') or define('PTW_HOT_IMG_OTH', 'ptw_hot_image_upload_others');
        defined('PTW_HOT_APP') or define('PTW_HOT_APP', 'ptw_hot_approval_esc_log');
        defined('PTW_HOT_IMG_APP') or define('PTW_HOT_IMG_APP', 'ptw_hot_image_upload_approval');
        //PTW HEIGHT
        defined('PTW_HEIGHT_FLOW_SEE') or define('PTW_HEIGHT_FLOW_SEE', 'ptw_height_main_flow');
        defined('PTW_HEIGHT_ITEMS') or define('PTW_HEIGHT_ITEMS', 'ptw_height_items_main_flow');
        defined('PTW_HEIGHT_IMG') or define('PTW_HEIGHT_IMG', 'ptw_height_image_upload_flow');
        defined('PTW_HEIGHT_IMG_OTH') or define('PTW_HEIGHT_IMG_OTH', 'ptw_height_image_upload_others');
        defined('PTW_HEIGHT_APP') or define('PTW_HEIGHT_APP', 'ptw_height_approval_esc_log');
        defined('PTW_HEIGHT_IMG_APP') or define('PTW_HEIGHT_IMG_APP', 'ptw_height_image_upload_approval');
        //PTW LIFTING
        defined('PTW_LIFTING_FLOW_SEE') or define('PTW_LIFTING_FLOW_SEE', 'ptw_lifting_main_flow');
        defined('PTW_LIFTING_ITEMS') or define('PTW_LIFTING_ITEMS', 'ptw_lifting_items_main_flow');
        defined('PTW_LIFTING_IMG') or define('PTW_LIFTING_IMG', 'ptw_lifting_image_upload_flow');
        defined('PTW_LIFTING_IMG_OTH') or define('PTW_LIFTING_IMG_OTH', 'ptw_lifting_image_upload_others');
        defined('PTW_LIFTING_APP') or define('PTW_LIFTING_APP', 'ptw_lifting_approval_esc_log');
        defined('PTW_LIFTING_IMG_APP') or define('PTW_LIFTING_IMG_APP', 'ptw_lifting_image_upload_approval');
        //PTW NIGHT
        defined('PTW_NIGHT_FLOW_SEE') or define('PTW_NIGHT_FLOW_SEE', 'ptw_night_main_flow');
        defined('PTW_NIGHT_ITEMS') or define('PTW_NIGHT_ITEMS', 'ptw_night_items_main_flow');
        defined('PTW_NIGHT_IMG_OTH') or define('PTW_NIGHT_IMG_OTH', 'ptw_night_image_upload_others');
        defined('PTW_NIGHT_APP') or define('PTW_NIGHT_APP', 'ptw_night_approval_esc_log');
        defined('PTW_NIGHT_IMG_APP') or define('PTW_NIGHT_IMG_APP', 'ptw_night_image_upload_approval');

        //PTW EXCAVATION
        defined('PTW_EXCAVATION_FLOW_SEE') or define('PTW_EXCAVATION_FLOW_SEE', 'ptw_excavation_main_flow');
        defined('PTW_EXCAVATION_ITEMS') or define('PTW_EXCAVATION_ITEMS', 'ptw_excavation_items_main_flow');
        defined('PTW_EXCAVATION_IMG') or define('PTW_EXCAVATION_IMG', 'ptw_excavation_image_upload_flow');
        defined('PTW_EXCAVATION_IMG_OTH') or define('PTW_EXCAVATION_IMG_OTH', 'ptw_excavation_image_upload_others');
        defined('PTW_EXCAVATION_APP') or define('PTW_EXCAVATION_APP', 'ptw_excavation_approval_esc_log');
        defined('PTW_EXCAVATION_IMG_APP') or define('PTW_EXCAVATION_IMG_APP', 'ptw_excavation_image_upload_approval');

        //Carbon  Emission
        defined('CAR_CAT_MAS') or define('CAR_CAT_MAS', 'carbon_category_master');
        defined('CAR_SUBCAT_MAS') or define('CAR_SUBCAT_MAS', 'carbon_subcategory_master');
        defined('CAR_SUBDATA_MAS') or define('CAR_SUBDATA_MAS', 'carbon_subcategorydata_master');

        defined('CAR_CONTR_MAS') or define('CAR_CONTR_MAS', 'carbon_country_master');
        defined('CAR_LOC_MAS') or define('CAR_LOC_MAS', 'carbon_location_master');
        defined('CAR_UOM_MAS') or define('CAR_UOM_MAS', 'carbon_uom_master');
        defined('CAR_PRO_MAS') or define('CAR_PRO_MAS', 'tialoc_carbon_production');
        defined('CAR_LCA_UOM_MAS') or define('CAR_LCA_UOM_MAS', 'carbon_lca_uom_master');
        defined('CAR_LCA_PRO_MAS') or define('CAR_LCA_PRO_MAS', 'carbon_lca_product');
        defined('CAR_LCA_REP') or define('CAR_LCA_REP', 'tialoc_lca_footprint');
        defined('CAR_PAT_MAS') or define('CAR_PAT_MAS', 'carbon_particular_master');
        defined('CAR_USA_MAIN') or define('CAR_USA_MAIN', 'carbon_usage_master');

        //Emergency
        defined('EMG_TYP_DISA') or define('EMG_TYP_DISA', 'emergency_typeof_disasters_master');
        defined('EMG_EQU_TYP') or define('EMG_EQU_TYP', 'emergency_equipment_type_master');
        defined('EMG_PRO_EQU') or define('EMG_PRO_EQU', 'emergency_protective_equipment_master');
        defined('EMG_USE_EQU') or define('EMG_USE_EQU', 'emergency_steps_using_equ');
        defined('EMG_PRO_FOL') or define('EMG_PRO_FOL', 'emergency_procedure_to_follow');
        defined('EMG_CONT') or define('EMG_CONT', 'emergency_contact');
        defined('EMG_ALERT') or define('EMG_ALERT', 'emergency_alert');

        $equip_type = [
            '1' => 'Excavator',
            '2' => 'Dumber',
            '3' => 'JCB',
            '4' => 'Hydra',
            '5' => ' F15',
            '6' => 'Crane',
            '7' => 'Other',

        ];
        defined('EXC_EQUIP_TYPE') or define('EXC_EQUIP_TYPE', $equip_type);

        $probable_hazard = [
            '1' => 'Falls into trenches or excavations',
            '2' => 'Tripping over equipment, debris and spoil',
            '3' => 'Excavated material or other objects falling on workers',
            '4' => 'Unstable adjacent structures',
            '5' => 'Mishandled or poorly placed materials',
            '6' => 'Exposure to underground services or overhead electrical cables',
            '7' => 'Hazardous atmosphere (noxious gases/lack of oxygen)',
            '8' => 'Toxic, irritating, flammable or explosive gases',
            '9' => 'Incidents involving vehicles and other mobile equipment'
        ];

        defined('EXC_PRO_HAZ') or define('EXC_PRO_HAZ', $probable_hazard);


        $allpermit = [
            '1' => 'General Work Permit',
            '2' => 'Hot Work Permit',
            '3' => 'Height Work Permit',
            '4' => 'Lifting Work Permit',
            '5' => 'Night Work Permit',
            '6' => 'Excavation Work Permit',
        ];
        defined('ALL_PERMIT_DROP') or define('ALL_PERMIT_DROP', $allpermit);

        $AuditPermission = [
            'view_supadmin' => [1, 4], //sup,admin
            'view_ad' => [4], // admin
            'view_assigner' => [5, 4, 1], //auditee,auditor
            'dept_head' => [6], // Department Head
            'listadd' => [1, 2, 3, 4, 5, 7],
            'view_filter' => [1, 2, 3, 4, 5, 7],
            'approve_final' => [5],

            'fix' => [2], // Normal User
            'verifier' => [3], // Verifier
            'approve' => [5], //approver
            'reviewer' => [7], //Reviewer

            //Log
            'view_approval_log' => [3, 4, 5, 7],
            'view_approve_final_log' =>  [3, 4, 5, 7],
            'view_action_log' =>  [3, 4, 5, 7],
        ];

        defined('AUDITPERM') or define('AUDITPERM', $AuditPermission);
        $frequency = [
            '1' => 'Monthly',
            '2' => 'Bi-Monthly',
            '3' => 'Quarterly',
            '4' => 'Half-Yearly',
            '5' => 'Yearly',
            '6' => 'Bi-Yearly',
            '7' => '5 Years',
            '8' => 'Weekly',
            '9' => 'Daily',
        ];


        defined('FREQUENCY') or define('FREQUENCY', $frequency);

        $ptw_status_label = [
            ''  => 'Select Status',
            '0' => "<label class='btn btn-xs btn-warning'>Drafted</label>",
            '1' => "<label class='btn btn-xs btn-success'>Reviewer Pending</label>",
            '2' => "<label class='btn btn-xs btn-danger'>Permit Reopen/Stopped</label>",
            '3' => "<label class='btn btn-xs btn-success'>Permit Closed</label>",
            '4' => "<label class='btn btn-xs btn-warning'>Approver - Approval Pending</label>",
            '5' => "<label class='btn btn-xs btn-danger'>Permit Rejected By Reviewer</label>",
            '6' => "<label class='btn btn-xs btn-warning'>Permit Approved By Approver</label>",
            '7' => "<label class='btn btn-xs btn-danger'>Permit Rejected By Approver</label>",
            '8' => "<label class='btn btn-xs btn-warning'>Reopen - Reviewer Not Reviewed</label>",
            '9' => "<label class='btn btn-xs btn-warning'>Reopen - Approver Not Approved</label>",
        ];
        defined('PTW_STATUS') or define('PTW_STATUS', $ptw_status_label);

        $shift_drop = [
            '' => 'Select Shift',
            '1' => 'Day',
            '2' => 'Night',
        ];
        defined('SHIFT_DROP') or define('SHIFT_DROP', $shift_drop);

        $precaution_status_drop = [
            '1' => 'Yes',
            '2' => 'No',
            '3' => 'NA',
        ];
        defined('PRE_STATUS') or define('PRE_STATUS', $precaution_status_drop);

        $cronTo_PlantHead_Escalation_Times = 3;
        defined('cronTo_PlantHead_Escalation_Times') or define('cronTo_PlantHead_Escalation_Times', $cronTo_PlantHead_Escalation_Times);

        //Template Constant
        defined('TWO_FACTOR_AUTHENTICATION') or define('TWO_FACTOR_AUTHENTICATION', 'TWO_FACTOR_AUTHENTICATION');
        defined('PASS_CHANGE_INTERVAL') or define('PASS_CHANGE_INTERVAL', 'PASS_CHANGE_INTERVAL');
        defined('INCORRECT_PASS_COUNT') or define('INCORRECT_PASS_COUNT', 'INCORRECT_PASS_COUNT');
        defined('CONTINUES_PASS_INTERVAL') or define('CONTINUES_PASS_INTERVAL', 'CONTINUES_PASS_INTERVAL');
        defined('IP_BLOCKING_TIME') or define('IP_BLOCKING_TIME', 'IP_BLOCKING_TIME');
        defined('CAPTCHA') or define('CAPTCHA', 'CAPTCHA');
        defined('CAPTCHA_TYPE') or define('CAPTCHA_TYPE', 'CAPTCHA_TYPE');
        defined('RESEND_OTP_TIME') or define('RESEND_OTP_TIME', 'RESEND_OTP_TIME');



        //end incident

        //Two Factor Authentication Type
        defined('EMAIL') or define('EMAIL', '1');
        defined('PHONE') or define('PHONE', '2');
        defined('WHATSAPP') or define('WHATSAPP', '3');
        defined('TOTP') or define('TOTP', '4');

        //Captcha Type
        defined('TEXT_CAPTCHA') or define('TEXT_CAPTCHA', '1');
        // defined('CALCULATION_CAPTCHA') or define('CALCULATION_CAPTCHA', '2');
        defined('GOOGLE_CAPTCHA') or define('GOOGLE_CAPTCHA', '3');

        defined('ACTIVE') or define('ACTIVE', '1');
        defined('INACTIVE') or define('INACTIVE', '0');




        //Contractor
        defined('CONTOR') or define('CONTOR', 'contractor_details');
        defined('COM_CERT') or define('COM_CERT', 'competency_certificate');

        /// Hira Management

        defined('HIRA_RISK_RATE') or define('HIRA_RISK_RATE', 'hira_risk_rate');
        defined('HIRA_MAIN') or define('HIRA_MAIN', 'hira_main_flow');
        defined('HIRA_MAIN_LOG') or define('HIRA_MAIN_LOG', 'hira_main_flow_log');
        defined('HIRA_RISK') or define('HIRA_RISK', 'hira_risk_pro_flow');
        defined('ATAR_FLOW_HIRA') or define('ATAR_FLOW_HIRA', 'hira_atar_flow');

        defined('HIRA_HAZA_NAME') or define('HIRA_HAZA_NAME', 'hira_hazard_name');
        defined('HIRA_HAZA_CAU') or define('HIRA_HAZA_CAU', 'hira_cause_effect');
        defined('HIRA_EXIT_RI_CN') or define('HIRA_EXIT_RI_CN', 'hira_ex_risk_control');

        //   Hira Atar
        defined('HIRA_ACT_LOG') or define('HIRA_ACT_LOG', 'hira_action_taken_log');
        defined('HIRA_APP_ESC_LOG') or define('HIRA_APP_ESC_LOG', 'hira_atar_approval_escalation_log');
        defined('HIRA_ESC_LOG') or define('HIRA_ESC_LOG', 'hira_atar_escalation_log');
        defined('HIRA_ATAR_IMG_SEE') or define('HIRA_ATAR_IMG_SEE', 'hira_atar_image_upload');

        $hira_flow_status_label = [
            '0' => '<label class="btn btn-xs btn-warning">Drafted</label>',
            '1' => '<label class="btn btn-xs btn-info">Waiting to perform HIRA </label>',
            '2' => '<label class="btn btn-xs btn-warning">Waiting for Reviewer Approval</label>',
            '3' => '<label class="btn btn-xs btn-success">Reviewer Approved</label>',
            '4' => '<label class="btn btn-xs btn-success">HIRA Completed</label>',
            '-3' => '<label class="btn btn-xs btn-danger">Reviewer Rejected</label>',
            '-4' => '<label class="btn btn-xs btn-danger">HIRA Rejected</label>',
        ];

        defined('Hira_status') or define('Hira_status', $hira_flow_status_label);

        $status_label_hir = [
            ''  => '<label class="btn btn-xs btn-secondary">Select Status</label>',
            '1' => '<label class="btn btn-xs btn-warning">Pending</label>',
            '2' => '<label class="btn btn-xs btn-info">Irrelevant</label>',
            '3' => '<label class="btn btn-xs btn-success">Approved & Closed</label>',
            '4' => '<label class="btn btn-xs btn-warning">CA Pending</label>',
            '5' => '<label class="btn btn-xs btn-primary">Waiting For Approval</label>',
            '7' => '<label class="btn btn-xs btn-danger">Rejected</label>',
            '8' => '<label class="btn btn-xs btn-dark">Overdue</label>',
            '9' => '<label class="btn btn-xs btn-dark">Closed</label>', // Status Details dropdown closed
        ];

        defined('Hira_atar_status') or define('Hira_atar_status', $status_label_hir);

        $hir_permission = [
            'listadd' => [2, 7],
            'approve' => [5],
            'review' => [7],
            'verify' => [3],
            'view_supadmin' => [1],
            'view_ad' => [4],
            'view_hr' => [3],
            'view_filter' => [1, 2, 3, 4, 5, 7],
        ];
        defined('HIRA_PER') or define('HIRA_PER', $hir_permission);




        // trainng management
        defined('TRNG_ASS_MAS') or define('TRNG_ASS_MAS', 'trng_assessment_master');
        defined('TRNG_PPE_MAS') or define('TRNG_PPE_MAS', 'trng_ppe_master');
        defined('TRNG_VISITOR_FLOW_SEE') or define('TRNG_VISITOR_FLOW_SEE', 'trng_visitor_main_flow');
        defined('TRNG_VST_EMP') or define('TRNG_VST_EMP', 'trng_visitor_employee_details');
        defined('TRNG_EMP_DESIG_MAS') or define('TRNG_EMP_DESIG_MAS', 'trng_emp_designation_master');
        defined('TRNG_IND_EMP_MAS') or define('TRNG_IND_EMP_MAS', 'trng_ind_employee_master');
        defined('TRNG_EMP_FLOW_SEE') or define('TRNG_EMP_FLOW_SEE', 'trng_emp_main_flow');
        defined('TRNG_IND_EMP_DETAILS') or define('TRNG_IND_EMP_DETAILS', 'trng_induction_emp_details');
        defined('TRNG_TEST_EMP') or define('TRNG_TEST_EMP', 'trng_test_ind_employee');
        defined('TRNG_QUES_MAS') or define('TRNG_QUES_MAS', 'trng_fb_question_master');
        defined('TRNG_FLOW_SEE') or define('TRNG_FLOW_SEE', 'trng_main_flow');
        defined('TRNG_EMP_DETAILS') or define('TRNG_EMP_DETAILS', 'trng_training_emp_details');
        defined('TRNG_FB_FORM') or define('TRNG_FB_FORM', 'trng_feedback_form');
        defined('TRNG_TOOLBOX_FLOW_SEE') or define('TRNG_TOOLBOX_FLOW_SEE', 'trng_toolbox_main_flow');
        defined('TRNG_TOOLBOX_EMP') or define('TRNG_TOOLBOX_EMP', 'trng_toolbox_employee_details');

        config([
            'visitor_status' => [
                0 => '<label class="bg-warning p-1 small rounded">Drafted</label>',
                1 => '<label class="bg-info p-1 small rounded">Scheduled</label>',
                2 => '<label class="bg-warning p-1 small rounded">Irrelevant</label>',
                3 => '<label class="bg-success p-1 small rounded">Completed</label>',
                4 => '<label class="bg-warning p-1 small rounded">In Progress</label>',
            ]
        ]);
        config([
            'trng_status_label' => [
                0 => '<label class="bg-warning p-1 small rounded">Drafted</label>',
                1 => '<label class="bg-info p-1 small rounded">Scheduled</label>',
                2 => '<label class="bg-warning p-1 small rounded">Irrelevant</label>',
                3 => '<label class="bg-success p-1 small rounded">Completed</label>',
                4 => '<label class="bg-warning p-1 small rounded">In Progress</label>',
                8 => '<label class="bg-danger p-1 small rounded">OverDue</label>',
            ]
        ]);


        config([
            'visitor_allowance' => [
                '1' => 'Allowed',
                '2' => 'Not Allowed',
            ]
        ]);
        config([
            'employee_status_drop' => [
                '2' => "<label class='btn btn-xs btn-warning'>Assessment Pending</label>",
                '3' => "<label class='btn btn-xs btn-success'>Assessment Cleared</label>",
                '4' => "<label class='btn btn-xs btn-danger'>Assessment Failed</label>",
                '5' => "<label class='btn btn-xs btn-danger'>Assessment Failed</label>",
                '6' => "<label class='btn btn-xs btn-success'>Assessment Submitted</label>",
            ]
        ]);

        View::composer('*', function ($view) {

            /**
             * Left Menu Function
             */

            $mymenu = range(1, 500);
            $menu_permission = [];
            if (Auth::check()) {

                if (CheckUserRole(ROLE_SUPERADMIN)) {

                    $roleIds = string_to_array(Auth::user()->role);
                    $userRoles =  UserRole::whereIn('id', $roleIds)->get();

                    $mymenu = [];
                    foreach ($userRoles as $role) {

                        $permissionArray = ($role->role_permission == "" || $role->role_permission == null) ? [] : string_to_array($role->role_permission);

                        $mymenu = array_unique(array_merge($mymenu, $permissionArray));
                    }

                    $mymenu = range(1, 500);
                    $menu_permission = range(1, 500);
                } else {

                    $roleIds = string_to_array(Auth::user()->role);
                    $userRoles =  UserRole::whereIn('id', $roleIds)->get();

                    $mymenu = [];
                    foreach ($userRoles as $role) {
                        $permissionArray = ($role->role_permission == "" || $role->role_permission == null) ? [] : string_to_array($role->role_permission);

                        $mymenu =   array_unique(array_merge($mymenu, $permissionArray));
                    }
                    $menu_permission = $mymenu;
                }
            }

            $menu = DB::table(MENU)
                ->select('id', 'name', 'namekey', 'link', 'icon', 'parent_id', 'is_parent', 'is_module', 'sort_order')
                ->where('status', 1)
                ->where('trash', 'NO')
                ->whereIn('id', $mymenu)
                ->orderBy('parent_id', 'asc')
                ->orderBy('sort_order', 'asc')
                ->get();

            $menu_lsit = get_admin_menu($menu, $menu_permission);

            View::share('left_menu', $menu_lsit);

            if (session()->has('locale')) {
                $langid = session()->get('locale');
            } else {
                $langid = env('APP_LOCALE');
            }
            $currentlanguage = Language::where('short_name', $langid)->first();
            View::share('currentlanguage', $currentlanguage);
            $rtlLanguages = ['ar', 'ur', 'he', 'fa']; // adjust to whatever short_name codes you use
            $isRtl = in_array($langid, $rtlLanguages);
            View::share('isRtl', $isRtl);
            $languageDetails = Language::orderBy('sort_order', 'ASC')->get();
            View::share('languageDetails', $languageDetails);

            if (Auth::check()) {
                $theme = Auth::user()->theme;
            } else {
                $theme = 'light-skin';
            }

            if ($theme  == '' ||  $theme  == null ||  $theme  == 'light-skin') {
                $themetype = 'light-skin';
            } else {
                $themetype = 'dark-skin';
            }

            View::share('themetype', $themetype);


            /**
             * Notification Function
             */

            $notification_list_array = Notification::select('*')
                ->whereRaw("FIND_IN_SET(?, assigned_user) > 0", [Auth::id()]);

            $notification_list_array = $notification_list_array->orderBy('id', 'DESC')->paginate(20);
            $notification_list = $notification_list_array->toArray();

            $userReadCount = NotificationLog::where('user_id', Auth::id())->count();
            $data_array = [];
            foreach ($notification_list_array as $listdata) {
                $data = [];

                $message =   json_decode($listdata->mobile_notification);
                $viewed_user =   string_to_array($listdata->viewed_user);

                $viewed_status = 0;
                if (in_array(Auth::id(), $viewed_user)) {
                    $viewed_status = 1;
                } else {
                    $viewed_status = 0;
                }

                $data['id'] = $listdata->id;
                $data['title'] = $message->title ?? '';
                $data['message'] = $message->message ?? '';
                $data['icon'] = $message->icon ?? '';
                $data['web_link'] = $listdata->web_link;
                $data['time'] = timeago($listdata->created_at);
                $data['created_at'] = Displaydatetimeformat($listdata->created_at);
                $data['read_status'] = $viewed_status;

                $data_array[] = $data;
            }
            $unreadCount = $notification_list['total'] - $userReadCount;
            View::share('unreadCount', $unreadCount);
            View::share('notification_list', $data_array);
        });
    }
}
