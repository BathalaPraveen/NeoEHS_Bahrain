<?php

return [

    // Page / breadcrumb / heading
    'admin_dashboard_title' => 'நிர்வாக டாஷ்போர்டு',
    'admin_breadcrumb' => 'நிர்வாகி',
    'admin_dashboard_heading' => 'நிர்வாக டாஷ்போர்டு',

    // Main dashboard master link names (DashboardController@indexDashboard)
    'dashboard_company_link' => 'நிறுவனம்',
    'dashboard_location_link' => 'இருப்பிடம்',
    'dashboard_unit_link' => 'பிரிவு',
    'dashboard_department_link' => 'துறை',
    'dashboard_employee_link' => 'பணியாளர்',
    'dashboard_contractor_link' => 'ஒப்பந்தக்காரர்',
    'dashboard_observation_link' => 'கண்காணிப்பு மேலாண்மை',
    'dashboard_safety_meeting_link' => 'பாதுகாப்புக் கூட்டம்',
    'dashboard_audit_plan_link' => 'தணிக்கைத் திட்டம்',
    'dashboard_inspection_link' => 'ஆய்வு',
    'dashboard_general_permit_link' => 'பொது அனுமதி',
    'dashboard_policy_link' => 'கொள்கை',
    'dashboard_safety_equipment_stock_link' => 'பாதுகாப்பு உபகரண கையிருப்பு',
    'dashboard_chemical_stock_link' => 'இரசாயன கையிருப்பு',
    'dashboard_waste_management_link' => 'கழிவு மேலாண்மை',
    'dashboard_machine_link' => 'இயந்திரம்',
    'dashboard_legal_compliance_link' => 'சட்ட இணக்கம்',
    'dashboard_document_link' => 'ஆவணம்',
    'dashboard_monthly_incident_link' => 'மாதாந்திர சம்பவம்',

    // Static (non-masterLink) card labels
    'project_card_label' => 'திட்டம்',
    'hira_card_label' => 'ஹிரா',
    'incident_card_label' => 'சம்பவம்',
    'hse_induction_card_label' => 'மொத்த HSE இன்டக்‌ஷன் மொத்தம்',
    'visitor_induction_card_label' => 'மொத்த பார்வையாளர் இன்டக்‌ஷன்',
    'hse_training_card_label' => 'மொத்த HSE பயிற்சி',
    'toolbox_talk_card_label' => 'மொத்த டூல்பாக்ஸ் டாக் கூட்டம்',
    'emergency_card_label' => 'அவசரநிலை',

    // Chart card titles
    'project_report_month_title' => 'திட்ட அறிக்கை - மாதங்கள் அடிப்படையில்',
    'hira_report_month_title' => 'HIRA - மாதங்கள் அடிப்படையில்',
    'observation_report_month_title' => 'கண்காணிப்பு அறிக்கை - மாதங்கள் அடிப்படையில்',
    'incident_report_month_title' => 'சம்பவ அறிக்கை - மாதங்கள் அடிப்படையில்',
    'training_calendar_title' => 'பயிற்சி நாட்காட்டி',
    'audit_plan_report_month_title' => 'தணிக்கைத் திட்டம் - மாதங்கள் அடிப்படையில்',
    'inspection_report_month_title' => 'ஆய்வு அறிக்கை - மாதங்கள் அடிப்படையில்',
    'general_permit_report_month_title' => 'பொது அனுமதி - மாதங்கள் அடிப்படையில்',
    'policy_report_month_title' => 'கொள்கை அறிக்கை - மாதங்கள் அடிப்படையில்',
    'ppe_stock_report_month_title' => 'PPE கையிருப்பு அறிக்கை - மாதம் அடிப்படையில்',
    'chemical_stock_report_month_title' => 'இரசாயன கையிருப்பு அறிக்கை - மாதம் அடிப்படையில்',
    'waste_stoke_report_month_title' => 'கழிவு கையிருப்பு அறிக்கை - மாதங்கள் அடிப்படையில்',
    'safety_meeting_report_month_title' => 'பாதுகாப்புக் கூட்டம் - மாதங்கள் அடிப்படையில்',
    'machinery_report_month_title' => 'இயந்திர அறிக்கை - மாதங்கள் அடிப்படையில்',
    'legal_compliance_report_month_title' => 'சட்ட இணக்க அறிக்கை - மாதங்கள் அடிப்படையில்',
    'document_report_month_title' => 'ஆவண அறிக்கை - மாதங்கள் அடிப்படையில்',
    'emergency_report_month_title' => 'அவசரநிலை அறிக்கை - மாதங்கள் அடிப்படையில்',

    // Chart categories shared label (used for headerCategory in exports)
    'month' => 'மாதம்',

    // Chart export filenames (CSV/SVG/PNG download names)
    'project_monthwise_filename' => 'Project_Monthwise',
    'observation_monthwise_filename' => 'Observation_Monthwise',
    'audit_plan_monthwise_filename' => 'Audit_Plan_Monthwise',
    'inspection_monthwise_filename' => 'Inspection_Monthwise',
    'general_permit_monthwise_filename' => 'General_Permit_Monthwise',
    'policy_monthwise_filename' => 'Policy_Monthwise',
    'equipment_stock_filename' => 'Equipment_Stock',
    'chemical_stock_filename' => 'Chemical_Stock',
    'waste_stoke_monthwise_filename' => 'Waste_Stoke_Monthwise',
    'meeting_monthwise_filename' => 'Meeting_Monthwise',
    'machine_monthwise_filename' => 'Machine_Monthwise',
    'hira_monthwise_filename' => 'Hira_Monthwise',
    'legal_monthwise_filename' => 'Legal_Monthwise',
    'document_monthwise_filename' => 'Document_Monthwise',
    'emergency_report_filename' => 'Emergency_Report',

    // Chart export header values
    'observation_count_label' => 'கண்காணிப்பு எண்ணிக்கை',
    'audit_count_label' => 'தணிக்கை எண்ணிக்கை',
    'inspection_count_label' => 'ஆய்வு எண்ணிக்கை',
    'general_permit_count_label' => 'பொது அனுமதி எண்ணிக்கை',
    'policy_count_label' => 'கொள்கை',
    'equipment_stock_label' => 'உபகரண கையிருப்பு',
    'chemical_stock_label' => 'இரசாயன கையிருப்பு',
    'waste_label' => 'கழிவு',
    'meeting_count_label' => 'கூட்ட எண்ணிக்கை',
    'machine_label' => 'இயந்திரம்',
    'hira_count_label' => 'ஹிரா எண்ணிக்கை',
    'legal_label' => 'சட்டம்',
    'document_label' => 'ஆவணம்',

    // Chart tooltip suffixes (exact original spacing/wording preserved,
    // including pre-existing missing-leading-space quirks)
    'projects_suffix' => ' திட்டங்கள்',
    'observation_suffix' => 'கண்காணிப்பு',
    'incident_suffix' => ' சம்பவம்',
    'audit_plan_suffix' => 'தணிக்கைத் திட்டம்',
    'inspection_suffix' => ' ஆய்வு',
    'general_permit_suffix' => 'பொது அனுமதி',
    'policy_suffix' => 'கொள்கை',
    'equipment_stock_suffix' => 'உபகரண கையிருப்பு',
    'chemical_stock_suffix' => ' இரசாயன கையிருப்பு',
    'waste_stoke_suffix' => 'கழிவு கையிருப்பு',
    'meeting_suffix' => 'கூட்டம்',
    'machine_suffix' => 'இயந்திரம்',
    'legal_suffix' => 'சட்டம்',
    'document_suffix' => 'ஆவணம்',
    'emergency_suffix' => ' அவசரநிலை',

    // Cascading location/unit/department dropdown placeholders (short form,
    // distinct from common.select_loc/select_unit/select_dept which include "Name")
    'select_location_short' => 'இருப்பிடத்தைத் தேர்ந்தெடு',
    'select_unit_short' => 'பிரிவைத் தேர்ந்தெடு',
    'select_department_short' => 'துறையைத் தேர்ந்தெடு',

];