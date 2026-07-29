<?php

return [

    // Page / breadcrumb / heading
    'admin_dashboard_title' => 'Admin Dasboard',
    'admin_breadcrumb' => 'Admin',
    'admin_dashboard_heading' => 'Admin Dashboard',

    // Main dashboard master link names (DashboardController@indexDashboard)
    'dashboard_company_link' => 'company',
    'dashboard_location_link' => 'location',
    'dashboard_unit_link' => 'unit',
    'dashboard_department_link' => 'department',
    'dashboard_employee_link' => 'employee',
    'dashboard_contractor_link' => 'contractor',
    'dashboard_observation_link' => 'Observation Management',
    'dashboard_safety_meeting_link' => 'Safety Meeting',
    'dashboard_audit_plan_link' => 'audit plan',
    'dashboard_inspection_link' => 'Inspection',
    'dashboard_general_permit_link' => 'General Permit',
    'dashboard_policy_link' => 'policy',
    'dashboard_safety_equipment_stock_link' => 'Safety Equipment Stock',
    'dashboard_chemical_stock_link' => 'Chemical Stock',
    'dashboard_waste_management_link' => 'waste management',
    'dashboard_machine_link' => 'machine',
    'dashboard_legal_compliance_link' => 'legal compliance',
    'dashboard_document_link' => 'document',
    'dashboard_monthly_incident_link' => 'Monthly Incident',

    // Static (non-masterLink) card labels
    'project_card_label' => 'Project',
    'hira_card_label' => 'Hira',
    'incident_card_label' => 'Incident',
    'hse_induction_card_label' => 'Total HSE Induction Total',
    'visitor_induction_card_label' => 'Total Visitor Induction',
    'hse_training_card_label' => 'Total HSE Training',
    'toolbox_talk_card_label' => 'Total Toolbox Talk Meeting',
    'emergency_card_label' => 'Emergency',

    // Chart card titles
    'project_report_month_title' => 'Project Report - Based on Months',
    'hira_report_month_title' => 'HIRA - Based on Months',
    'observation_report_month_title' => 'Observation Report - Based on Months',
    'incident_report_month_title' => 'Incident Report - Based on Months',
    'training_calendar_title' => 'Training Calendar',
    'audit_plan_report_month_title' => 'Audit Plan - Based on Months',
    'inspection_report_month_title' => 'Inspection Report - Based on Months',
    'general_permit_report_month_title' => 'General Permit - Based on Months',
    'policy_report_month_title' => 'Policy Report - Based on Months',
    'ppe_stock_report_month_title' => 'PPE Stock Report - Based on Month',
    'chemical_stock_report_month_title' => 'Chemical Stock Report - Based on Month',
    'waste_stoke_report_month_title' => 'Waste Stoke Report - Based on Months',
    'safety_meeting_report_month_title' => 'Safety Meeting - Based on Months',
    'machinery_report_month_title' => 'Machinery Report - Based on Months',
    'legal_compliance_report_month_title' => 'Legal Compliance Report - Based on Months',
    'document_report_month_title' => 'Document Report - Based on Months',
    'emergency_report_month_title' => 'Emergency Report - Based on Months',

    // Chart categories shared label (used for headerCategory in exports)
    'month' => 'Month',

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
    'observation_count_label' => 'Observation Count',
    'audit_count_label' => 'Audit Count',
    'inspection_count_label' => 'Inspection Count',
    'general_permit_count_label' => 'General Permit Count',
    'policy_count_label' => 'Policy',
    'equipment_stock_label' => 'Equipment Stock',
    'chemical_stock_label' => 'Chemical Stock',
    'waste_label' => 'Waste',
    'meeting_count_label' => 'Meeting Count',
    'machine_label' => 'Machine',
    'hira_count_label' => 'Hira Count',
    'legal_label' => 'Legal',
    'document_label' => 'Document',

    // Chart tooltip suffixes (exact original spacing/wording preserved,
    // including pre-existing missing-leading-space quirks)
    'projects_suffix' => ' Projects',
    'observation_suffix' => 'Observation',
    'incident_suffix' => ' incident',
    'audit_plan_suffix' => 'Audit Plan',
    'inspection_suffix' => ' Inspection',
    'general_permit_suffix' => 'General Permit',
    'policy_suffix' => 'Policy',
    'equipment_stock_suffix' => 'Equipment Stock',
    'chemical_stock_suffix' => ' Chemical Stock',
    'waste_stoke_suffix' => 'Waste Stoke',
    'meeting_suffix' => 'Meeting',
    'machine_suffix' => 'Machine',
    'legal_suffix' => 'Legal',
    'document_suffix' => 'Document',
    'emergency_suffix' => ' Emergency',

    // Cascading location/unit/department dropdown placeholders (short form,
    // distinct from common.select_loc/select_unit/select_dept which include "Name")
    'select_location_short' => 'Select Location',
    'select_unit_short' => 'Select Unit',
    'select_department_short' => 'Select Department',

];