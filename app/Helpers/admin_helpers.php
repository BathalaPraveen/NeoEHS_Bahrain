<?php

use App\Models\User;
use App\Models\Admin\Master\Designation;
use App\Models\Admin\Master\Project;
use App\Models\Project_Management\Project_Model;
use App\Models\Project_Management\Project_Task_Model;

use App\Models\Safety_Models\Safety_Ppe_Stock_Model;
use App\Models\Safety_Models\Safety_Ppe_Supplier_Model;
use App\Models\Safety_Models\Safety_Ppe_Issue_Model;
use App\Models\Safety_Models\Safety_Ppe_Return_Model;

use App\Models\Chemical_Model\Chem_Eq_Details_Model;
use App\Models\Chemical_Model\Chem_Issue_Model;
use App\Models\Chemical_Model\Chem_Return_Model;



use App\Models\safety_meeting\Meeting_Model;
use App\Models\safety_meeting\Meeting_Task_Model;
use App\Models\Legal_Compliance\Legal_Compliance_Model;
use App\Models\Ptw\Permit\Ptw_General_Permit;
use App\Models\Ptw\Permit\Ptw_Hot_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Height_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Lifting_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Night_Permit_Modal;
use App\Models\Ptw\Permit\Ptw_Excavation_Permit_Modal;
use App\Models\Inspection\Inspection_Model;

use App\Models\Document_management\Document_Manage_Model;
use App\Models\Document_management\Document_Assign_Model;
use App\Models\UserRole;
use App\Models\Master\Work;
use Illuminate\Support\Str;
use App\Models\Master\Topic;

use App\Models\Notification;
use App\Models\Admin\Master\Company;
use App\Models\Admin\Master\Unit;
use App\Models\Admin\Employee;
use App\Models\Admin\Master\Line;
use App\Models\Admin\Master\Type;
use App\Models\Admin\Master\Department;
use Illuminate\Support\Facades\DB;

use App\Models\Admin\UAUC\UAUCForm;
use App\Models\Admin\Audit\AuditPlan;
use App\Models\Admin\Audit\Master\Clause;
use App\Models\Admin\Master\Division;

use App\Models\Admin\Master\Location;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\Master\SubLocation;
use App\Models\Admin\Audit\Master\Standard;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\WebPushConfig;
use App\Models\Admin\UAUC\Master\HazardIssue;
use App\Models\Admin\Master\BusinessUnitManagement;
use App\Models\Admin\EmployeeManagement\PositionModel;
use App\Models\Admin\IncidentManagement\IncidentInvestigation;
use App\Models\Admin\IncidentManagement\IncidentNotification;
use App\Models\Admin\InspectionManagement\InspectionList;
use App\Models\Admin\InspectionManagement\Master\Checklist;
use App\Models\Admin\Master\Department as MasterDepartment;
use App\Models\Admin\IncidentManagement\master\IncidentActivity;
use App\Models\Admin\IncidentManagement\master\IncidentCategory;
use App\Models\Admin\InspectionManagement\Car;
use App\Models\Admin\InspectionManagement\Master\CheckListSubType;
use App\Models\Admin\LearningManagement\ContractorRegistration;
use App\Models\Admin\LearningManagement\Master\QuizQuestion;
use App\Models\Admin\LearningManagement\Master\SafetyBriefingMaterial;
use App\Models\Admin\IncidentManagement\master\IncidentClassification;
use App\Models\Admin\IncidentManagement\NonConformanceDetails;
use App\Models\Admin\LearningManagement\SafetyBriefingByContractorPic;
use App\Models\Admin\LearningManagement\VisitorsRegistration;
use App\Models\Admin\LegalRegister\ActMaster;
use App\Models\Admin\LegalRegister\Legalregistercar;
use App\Models\Admin\IncidentManagement\master\EventType;
use App\Models\Admin\IncidentManagement\IncidentBodyParts;
use App\Models\Admin\IncidentManagement\master\LocationCategory;
use App\Models\Admin\IncidentManagement\master\OperationalIncident;
use App\Models\Admin\LegalRegister\LegalRegister;
use App\Models\Admin\LegalRegister\LegalRegisterAct;
use App\Models\Admin\Master\OtherFacilities;
use App\Models\Admin\Observation\Observation_Model;
use App\Models\Waste_Management\Main_Category_Master_Model;
use App\Models\Waste_Management\Waste_Management_Model;
use App\Models\Waste_Management\Waste_Type_Master_Model;
use App\Models\Waste_Management\Sub_Category_Master_Model;
use App\Models\Waste_Management\UOM_Master_Model;
use App\Models\Waste_Management\Vendor_Master_Model;
use App\Models\Chemical_Model\Chem_Stock_Model;
use App\Models\Chemical_Model\Chem_Supplier_Model;
use App\Models\Machinery_Management\Mach_Supplier_Model;
use App\Models\Machinery_Management\Mach_Machinery_Model;
use App\Models\Machinery_Management\Mach_Schedule_Model;
use App\Models\Policy_Management\Policy\Policy_Main_Model;
use App\Models\Policy_Management\Policy\Policy_Assign_Model;
use App\Models\Audit\Audit_Plan_Model;
use App\Models\Audit\Audit_report\Audit_Report_Model;
use App\Models\Audit\Audit_CA_Model;
use App\Models\Admin\Incident\Atar\Atar_Incident_Model;

use App\Models\Admin\Hira_management\Hira_Model;
use App\Models\Admin\Hira_management\Hira_atar_flow;
use App\Models\Contractor\Contractor;
use App\Models\Carbon_Emission\Masters\Carbon_Production_Model;
/*
 * Menu bar start
 */


if (!function_exists('get_admin_menu')) {

    function get_admin_menu($menu, $menu_permission)
    {
        $menu_array = [];
        $i = 0;

        foreach ($menu as $value) {
            $menu_array[$value->parent_id][$i] = [
                'id'         => $value->id,
                'name'       => $value->name,
                'link'       => $value->link,
                'icon'       => $value->icon,
                'is_parent'  => $value->is_parent,
                'parent_id'  => $value->parent_id,
                'sort_order' => $value->sort_order,
            ];
            $i++;
        }

        $html = '<ul class="main-menu">';

        if (!empty($menu_array[0])) {
            foreach ($menu_array[0] as $value) {

                if (!in_array($value['id'], $menu_permission)) {
                    continue;
                }

                $link_name = $value['name'];
                $link_icon = $value['icon'];

                if ($value['is_parent']) {

                    $html .= '<li class="slide has-sub">';
                    $html .= '<a href="javascript:void(0);" class="side-menu__item">
                                <i class="ri-arrow-down-s-line side-menu__angle"></i>
                                <img src="' . admin_url($link_icon) . '" class="fs-4 pe-1" style="height: 40px;" />
                                <span class="side-menu__label mx-1">' . $link_name . '</span>
                              </a>';

                    if (isset($menu_array[$value['id']])) {

                        $parentdetails = [
                            'id' => $value['id'],
                            'name' => $value['name'],
                            'menu_id' => "link_" . encryptId($value['id'])
                        ];

                        $html .= get_admin_menuchild(
                            $menu_array[$value['id']],
                            $menu_array,
                            $parentdetails,
                            $menu_permission
                        );
                    }

                    $html .= '</li>';

                } else {

                    $href = admin_url($value['link']);

                    $html .= '<li class="slide">
                                <a href="' . $href . '" class="side-menu__item">
                                    <img src="' . admin_url($link_icon) . '" class="fs-4 pe-1" style="height: 30px; margin-right:10px" />
                                    <span class="side-menu__label">' . $link_name . '</span>
                                </a>
                              </li>';
                }
            }
        }

        $html .= '</ul>';

        return $html;
    }
}

if (!function_exists('get_admin_menuchild')) {

    function get_admin_menuchild($menu, $menu_array, $parent, $menu_permission)
    {
        $string = '<ul class="slide-menu child1">';

        foreach ($menu as $value) {

            if (!in_array($value['id'], $menu_permission)) {
                continue;
            }

            $link_name = $value['name'];
            $href = admin_url($value['link']);

            if ($value['is_parent'] && isset($menu_array[$value['id']])) {

                $string .= '<li class="slide has-sub p-1 ms-2 my-2 p-2">
                                <a href="javascript:void(0);" class="leftmenu-master">
                                    ' . $link_name . '
                                    <i class="ri-arrow-down-s-line side-menu__angle"></i>
                                </a>';

                $parentdetails = [
                    'id' => $value['id'],
                    'name' => $value['name'],
                    'menu_id' => "link_" . encryptId($value['id'])
                ];

                $string .= get_admin_menuchild(
                    $menu_array[$value['id']],
                    $menu_array,
                    $parentdetails,
                    $menu_permission
                );

                $string .= '</li>';

            } else {

                $string .= '<li class="slides p-1 ms-2 my-2 p-2">
                                <a href="' . $href . '" class="leftmenu-color text-decoration-none d-block">
                                    ' . $link_name . '
                                </a>
                            </li>';
            }
        }

        $string .= '</ul>';

        return $string;
    }
}



if (!function_exists('getRoleMenu')) {

    function getRoleMenu($menu)
    {

        $menu_array = array();
        $i = 0;

        foreach ($menu as $key => $value) {
            $menu_array[$value->parent_id][$i]['id'] = $value->id;
            $menu_array[$value->parent_id][$i]['name'] = $value->name;
            $menu_array[$value->parent_id][$i]['link'] = $value->link;
            $menu_array[$value->parent_id][$i]['icon'] = $value->icon;
            $menu_array[$value->parent_id][$i]['is_parent'] = $value->is_parent;
            $menu_array[$value->parent_id][$i]['parent_id'] = $value->parent_id;
            $menu_array[$value->parent_id][$i]['sort_order'] = $value->sort_order;
            $i++;
        }
        $html = "";


        $html .= '<tbody>';

        if (count($menu_array) > 0) {
            foreach ($menu_array[0] as $key => $value) {

                $class = $value['parent_id'];
                if ($value['is_parent'] != 0) {

                    $html .= '<tr> <td>' . $value['name'] . '<span style="float:right;"> <input type="checkbox" name="menu_' . $value['id'] . '_all" class="parent " data-id="' . encryptId($value['id']) . '" data-parentid="" id ="checkbox_' . encryptId($value['id']) . '"> <label for="checkbox_' . encryptId($value['id']) . '"> Select All </label> </span></td><td colspan="5"></td> </tr>';

                    if ($value['is_parent'] == '1' && isset($menu_array[$value['id']])) {

                        $html .= getRoleMenuChild($menu_array[$value['id']], $menu_array, 0);
                    }
                } else {

                    $html .= '<tr>
                    <td>' . $value['name'] . ' </td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_add" class="" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_edit" class="" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_view" class="" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_delete" class="" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_export" class="" data-id="" data-parentid="" ></td>
                    </tr>';
                }
            }
        }

        $html .= '</tbody>';
        return $html;
    }
}

if (!function_exists('getRoleMenuChild')) {

    function getRoleMenuChild($menu, $menu_array, $i = 0, $clsss = "")
    {

        $i = $i + 2;
        $string = '';

        foreach ($menu as $key => $value) {


            if ($value['is_parent'] == '1' && isset($menu_array[$value['id']])) {

                $clsss = encryptId($value['parent_id']);

                $string .= '<tr> <td style="padding:10px;padding-left:' . $i . 'rem;">' . $value['name'] . '  <span style="float:right;"> <input type="checkbox" name="menu_' . $value['id'] . '_all" class="parent ' . $clsss . '" data-id="' . encryptId($value['id']) . '" data-parentid="' . encryptId($value['parent_id']) . '" id ="checkbox_' . encryptId($value['id']) . '"> <label for="checkbox_' . encryptId($value['id']) . '"> Select All </label></span> </td><td colspan="5"></td> </tr>';



                $string .= getRoleMenuChild($menu_array[$value['id']], $menu_array, $i, $clsss);
            } else {
                $string .= '<tr>
                    <td style="padding:10px;padding-left:' . $i . 'rem;">' . $value['name'] . '</td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_add"  class="child ' . $clsss . " " . encryptId($value['parent_id']) . '" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_edit" class="child ' . $clsss . " " . encryptId($value['parent_id']) . '" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_view" class="child ' . $clsss . " " . encryptId($value['parent_id']) . '" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_delete" class="child ' . $clsss . " " . encryptId($value['parent_id']) . '" data-id="" data-parentid="" ></td>
                    <td><input type="checkbox" name="menu_' . $value['id'] . '_export" class="child ' . $clsss . " " . encryptId($value['parent_id']) . '" data-id="" data-parent></td>
                </tr>';
            }
        }


        return $string;
    }
}

if (!function_exists('getsequence')) {

    function getsequence($type)
    {
        switch ($type) {

            case 'HazardIssue':
                $count = HazardIssue::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'UC-' . getautogen($count);
                break;
            case 'LineID':
                $count = Line::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'LINE-' . getautogen($count);
                break;

            case 'type':
                $count = Type::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'TYPE-' . getautogen($count);
                break;

            case 'role':
                $count = UserRole::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'ROLE-' . getautogen($count);
                break;

            case 'businessUnitManagement':
                $count = BusinessUnitManagement::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'BUM-' . getautogen($count);
                break;

            case 'department':
                $count = Department::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'DEP-' . getautogen($count);
                break;

            case 'sublocation':
                $count = SubLocation::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SUB-' . getautogen($count);
                break;

            case 'division':
                $count = Division::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'DIV-' . getautogen($count);
                break;

            case 'UAUCForm':
                $count = UAUCForm::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'UAUC-' . getautogen($count);
                break;

            case 'PositionAutoGenId':
                $count = PositionModel::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'POS-' . getautogen($count);
                break;

            case 'location':
                $count = Location::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'LOC-' . getautogen($count);
                break;

            case 'standard':
                $count = Standard::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'STD-' . getautogen($count);
                break;

            case 'checklistsubtype':
                $count = CheckListSubType::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'CLST-' . getautogen($count);
                break;

            case 'checklist':
                $count = Checklist::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'CHECK-' . getautogen($count);
                break;

            case 'AuditPlan':
                $count = AuditPlan::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'Audit-' . getautogen($count);
                break;

            case 'incident':
                $count = IncidentActivity::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INCA-' . getautogen($count);
                break;

            case 'classification':
                $count = IncidentClassification::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INCC-' . getautogen($count);
                break;

            case 'inspection':
                $count = InspectionList::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INSP-' . getautogen($count);
                break;
            case 'incidentcategory':
                $count = IncidentCategory::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INCAT-' . getautogen($count);
                break;
            case 'safetymaterial':
                $count = SafetyBriefingMaterial::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SBM-' . getautogen($count);
                break;
            case 'quizquestion':
                $count = QuizQuestion::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'QUS-' . getautogen($count);
                break;
            case 'actmaster':
                $count = ActMaster::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'ACT-' . getautogen($count);
                break;
            case 'contractorId':
                $count = ContractorRegistration::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'CON-' . getautogen($count);
                break;
            case 'car':
                $count = Car::withoutGlobalScopes()->where('inspection_type', 1)->count();
                $count = $count + 1;
                $sequence = 'CAR-' . getautogen($count);
                break;
            case 'observation':
                $count = Car::withoutGlobalScopes()->where('inspection_type', 2)->count();
                $count = $count + 1;
                $sequence = 'OBS-' . getautogen($count);
                break;
            case 'safetyBriefingId':
                $count = SafetyBriefingByContractorPic::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SBI-' . getautogen($count);
                break;
            case 'visitorId':
                $count = VisitorsRegistration::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'VIS-' . getautogen($count);
                break;
            case 'IncidentNotification':
                $count = IncidentNotification::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INC-' . getautogen($count);
                break;
            case 'IncidentInvestigation':
                $count = IncidentInvestigation::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INV-' . getautogen($count);
                break;
            case 'IncidentCar':
                $count = NonConformanceDetails::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INC-CAR-' . getautogen($count);
                break;
            case 'LegalCar':
                $count = Legalregistercar::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'LEG-CAR-' . getautogen($count);
                break;
            case 'EventType':
                $count = EventType::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'EVENT-TYPE-' . getautogen($count);
                break;

            case 'othersfacilities':
                $count = OtherFacilities::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'FAC-' . getautogen($count);
                break;

            case 'IncidentRandomID':
                $count = IncidentBodyParts::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INCIDENTBODY-' . getautogen($count);
                break;

            case 'LocationCategory':
                $count = LocationCategory::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'LOC-CAT-' . getautogen($count);
                break;

            case 'OperationalIncident':
                $count = OperationalIncident::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'OP-INC-' . getautogen($count);
                break;

            case 'ActForm':
                $count = LegalRegister::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'LEG-ACT-' . getautogen($count);
                break;
            case 'clause':
                $count = Clause::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'CLA-' . getautogen($count);
                break;

            case 'designation':
                $count = Designation::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'DES-' . getautogen($count);
                break;

            case 'project':
                $count = Project::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'PRO-' . getautogen($count);
                break;
            case 'meeting':
                $count = Meeting_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'MEET-' . getautogen($count);
                break;
            case 'task':
                $count = Meeting_Task_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'TASK-' . getautogen($count);
                break;
            case 'projects':
                $count = Project_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'PROJECT-' . getautogen($count);
                break;
            case 'project_task':
                $count = Project_Task_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'TASK-' . getautogen($count);
                break;
            case 'supplier':
                $count = Safety_Ppe_Supplier_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SUP-' . getautogen($count);
                break;
            case 'stock':
                $count = Safety_Ppe_Stock_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'STOCK-' . getautogen($count);
                break;
            case 'company':
                $count = Company::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'CMP-' . getautogen($count);
                break;
            case 'unit':
                $count = Unit::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'UNIT-' . getautogen($count);
                break;
                 case 'waste_category':
                $count = Main_Category_Master_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-' . getautogen($count);
                break;
            case 'waste_subcategory':
                $count = Sub_Category_Master_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-SUB' . getautogen($count);
                break;
            case 'waste_uom':
                $count = UOM_Master_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-UOM' . getautogen($count);
                break;
            case 'waste_vendor':
                $count = Vendor_Master_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-VEN' . getautogen($count);
                break;
            case 'waste_management_disposal':
                $count = Waste_Management_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-DIS' . getautogen($count);
                break;
            case 'waste_management_disposal_report':
                $count = Waste_Management_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-DIS' . getautogen($count);
                break;
            case 'was_waste_type_master':
                $count = Waste_Type_Master_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'WAS-TYP' . getautogen($count);
                break;
            case 'supp':
                $count = Chem_Supplier_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SUP-' . getautogen($count);
                break;
            case 'chem_stock':
                $count = Chem_Stock_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'STOCK-' . getautogen($count);
                break;
            case 'mach_supp':
                $count = Mach_Supplier_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SUP-' . getautogen($count);
                break;
            case 'machine':
                $count = Mach_Machinery_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'MAC-' . getautogen($count);
                break;
            case 'schedule':
                $count = Mach_Schedule_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'SCH-' . getautogen($count);
                break;
            case 'policy':
                $count = Policy_Main_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'POLI-' . getautogen($count);
                break;
            case 'incidentatar':
                $count = Atar_Incident_Model::withoutGlobalScopes()->count();
                $count = $count + 1;
                $sequence = 'INC-ATAR-' . getautogen($count);
                break;

            default:
                $sequence = Str::random(5);
                break;
        }
        return $sequence;
    }
}

if (!function_exists('getEmployeeUsername')) {

    function getEmployeeUsername($userid)
    {

        $user = DB::table('master_employee')->select('name')->where('id', $userid)->where('trash', 'NO')->first();

        if ($user == null) {
            return '';
        } else {
            return $user->name;
        }
    }
}

if (!function_exists('gettotalCount')) {

    function gettotalCount($type)
    {

        switch ($type) {

            case 'company':
                $count = Company::count();
                break;
            case 'location':
                $count = Location::count();
                break;
            case 'unit':
                $count = Unit::count();
                break;
            case 'department':
                $count = Department::count();
                break;
            case 'employee':
                $count = Employee::count();
                break;
            case 'designation':
                $count = Designation::count();
                break;
            case 'observation':
                $count = Observation_Model::count();
                break;
            case 'audit_plan':
                $count = Audit_Plan_Model::count();
                break;
            case 'audit_report':
                $count = Audit_Report_Model::count();
                break;
            case 'audit_atar':
                $count = Audit_CA_Model::count();
                break;
            case 'inspection':
                $count = Inspection_Model::count();
                break;
            case 'general':
                $count = Ptw_General_Permit::count();
                break;
            case 'machine':
                $count = Mach_Machinery_Model::count();
                break;
            case 'schedule':
                $count = Mach_Schedule_Model::count();
                break;
            case 'hot':
                $count = Ptw_Hot_Permit_Modal::count();
                break;
            case 'height':
                $count = Ptw_Height_Permit_Modal::count();
                break;
            case 'lifting':
                $count = Ptw_Lifting_Permit_Modal::count();
                break;
            case 'night':
                $count = Ptw_Night_Permit_Modal::count();
                break;
            case 'excavation':
                $count = Ptw_Excavation_Permit_Modal::count();
                break;
            case 'policy':
                $count = Policy_Main_Model::count();
                break;
            case 'hira':
                $count = Hira_Model::count();
                break;
            case 'hira_atar':
                $count = Hira_atar_flow::count();
                break;

            case 'assignpolicy':
                $count = Policy_Assign_Model::count();
                break;
            case 'legal':
                $count = Legal_Compliance_Model::count();
                break;
            case 'meeting':
                $count = Meeting_Model::count();
                break;
            case 'meeting_task':
                $count = Meeting_Task_Model::count();
                break;
            case 'safety_issue':
                $count = Safety_Ppe_Issue_Model::sum('quantity_issued');
                break;
            case 'safety_return':
                $count = Safety_Ppe_Return_Model::sum('return_quantity');
                break;
            case 'safety_unusable':
                $count = Safety_Ppe_Return_Model::where('isusable', 0)->count();
                break;
            case 'safety_stock':
                $count = Safety_Ppe_Stock_Model::count();
                break;
            case 'chemical_stock':
                $count = Chem_Stock_Model::count();
                break;
            case 'chemical_issue':
                $count = Chem_Issue_Model::sum('quantity_issued');
                break;
            case 'chemical_return':
                $count = Chem_Return_Model::sum('return_quantity');
                break;
            case 'chemical_unusable':
                $count = Chem_Return_Model::where('isusable', 0)->count();
                break;
            case 'managedoc':
                $count = Document_Manage_Model::count();
                break;
            case 'assigndoc':
                $count = Document_Assign_Model::count();
                break;
            case 'waste':
                $count = Waste_Management_Model::count();
                break;
            case 'contractor':
                $count = Contractor::where('trash', 'NO')->count();
                break;
            case 'carbonproduction':
                $count = Carbon_Production_Model::where('trash', 'NO')->sum('total_production');
                break;
            default:
                $count = 0;
                break;
        }

        return $count;
    }
}
