<?php

return [

    // Page / breadcrumb / heading
    'admin_dashboard_title' => 'لوحة تحكم المسؤول',
    'admin_breadcrumb' => 'المسؤول',
    'admin_dashboard_heading' => 'لوحة تحكم المسؤول',

    // Main dashboard master link names (DashboardController@indexDashboard)
    'dashboard_company_link' => 'الشركة',
    'dashboard_location_link' => 'الموقع',
    'dashboard_unit_link' => 'الوحدة',
    'dashboard_department_link' => 'القسم',
    'dashboard_employee_link' => 'الموظف',
    'dashboard_contractor_link' => 'المقاول',
    'dashboard_observation_link' => 'إدارة الملاحظات',
    'dashboard_safety_meeting_link' => 'اجتماع السلامة',
    'dashboard_audit_plan_link' => 'خطة التدقيق',
    'dashboard_inspection_link' => 'التفتيش',
    'dashboard_general_permit_link' => 'تصريح عام',
    'dashboard_policy_link' => 'السياسة',
    'dashboard_safety_equipment_stock_link' => 'مخزون المعدات',
    'dashboard_chemical_stock_link' => 'مخزون المواد الكيميائية',
    'dashboard_waste_management_link' => 'إدارة النفايات',
    'dashboard_machine_link' => 'الآلة',
    'dashboard_legal_compliance_link' => 'الامتثال القانوني',
    'dashboard_document_link' => 'المستند',
    'dashboard_monthly_incident_link' => 'الحادث الشهري',

    // Static (non-masterLink) card labels
    'project_card_label' => 'المشروع',
    'hira_card_label' => 'المخاطر',
    'incident_card_label' => 'الحادث',
    'hse_induction_card_label' => 'إجمالي تعريف HSE الإجمالي',
    'visitor_induction_card_label' => 'إجمالي تعريف الزوار',
    'hse_training_card_label' => 'إجمالي تدريب HSE',
    'toolbox_talk_card_label' => 'إجمالي اجتماعات Toolbox Talk',
    'emergency_card_label' => 'الطوارئ',

    // Chart card titles
    'project_report_month_title' => 'تقرير المشروع - حسب الأشهر',
    'hira_report_month_title' => 'المخاطر - حسب الأشهر',
    'observation_report_month_title' => 'تقرير الملاحظات - حسب الأشهر',
    'incident_report_month_title' => 'تقرير الحوادث - حسب الأشهر',
    'training_calendar_title' => 'تقويم التدريب',
    'audit_plan_report_month_title' => 'خطة التدقيق - حسب الأشهر',
    'inspection_report_month_title' => 'تقرير التفتيش - حسب الأشهر',
    'general_permit_report_month_title' => 'تصريح عام - حسب الأشهر',
    'policy_report_month_title' => 'تقرير السياسة - حسب الأشهر',
    'ppe_stock_report_month_title' => 'تقرير مخزون معدات الوقاية الشخصية - حسب الشهر',
    'chemical_stock_report_month_title' => 'تقرير مخزون المواد الكيميائية - حسب الشهر',
    'waste_stoke_report_month_title' => 'تقرير مخزون النفايات - حسب الأشهر',
    'safety_meeting_report_month_title' => 'اجتماع السلامة - حسب الأشهر',
    'machinery_report_month_title' => 'تقرير الآلات - حسب الأشهر',
    'legal_compliance_report_month_title' => 'تقرير الامتثال القانوني - حسب الأشهر',
    'document_report_month_title' => 'تقرير المستندات - حسب الأشهر',
    'emergency_report_month_title' => 'تقرير الطوارئ - حسب الأشهر',

    // Chart categories shared label (used for headerCategory in exports)
    'month' => 'الشهر',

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
    'hira_monthwise_filename' => 'Risk_Monthwise',
    'legal_monthwise_filename' => 'Legal_Monthwise',
    'document_monthwise_filename' => 'Document_Monthwise',
    'emergency_report_filename' => 'Emergency_Report',

    // Chart export header values
    'observation_count_label' => 'عدد الملاحظات',
    'audit_count_label' => 'عدد التدقيقات',
    'inspection_count_label' => 'عدد عمليات التفتيش',
    'general_permit_count_label' => 'عدد التصاريح العامة',
    'policy_count_label' => 'السياسة',
    'equipment_stock_label' => 'مخزون المعدات',
    'chemical_stock_label' => 'مخزون المواد الكيميائية',
    'waste_label' => 'النفايات',
    'meeting_count_label' => 'عدد الاجتماعات',
    'machine_label' => 'الآلة',
    'hira_count_label' => 'عدد المخاطر',
    'legal_label' => 'قانوني',
    'document_label' => 'المستند',

    // Chart tooltip suffixes (exact original spacing/wording preserved,
    // including pre-existing missing-leading-space quirks)
    'projects_suffix' => ' مشاريع',
    'observation_suffix' => 'ملاحظة',
    'incident_suffix' => ' حادثة',
    'audit_plan_suffix' => 'خطة التدقيق',
    'inspection_suffix' => ' تفتيش',
    'general_permit_suffix' => 'تصريح عام',
    'policy_suffix' => 'سياسة',
    'equipment_stock_suffix' => 'مخزون المعدات',
    'chemical_stock_suffix' => ' مخزون المواد الكيميائية',
    'waste_stoke_suffix' => 'مخزون النفايات',
    'meeting_suffix' => 'اجتماع',
    'machine_suffix' => 'آلة',
    'legal_suffix' => 'قانوني',
    'document_suffix' => 'مستند',
    'emergency_suffix' => ' طوارئ',

    // Cascading location/unit/department dropdown placeholders (short form,
    // distinct from common.select_loc/select_unit/select_dept which include "Name")
    'select_location_short' => 'اختر الموقع',
    'select_unit_short' => 'اختر الوحدة',
    'select_department_short' => 'اختر القسم',

];