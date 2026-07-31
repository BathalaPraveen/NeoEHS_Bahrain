<?php

return [

    // Page / breadcrumb / heading
    'admin_dashboard_title' => 'Papan Pemuka Admin',
    'admin_breadcrumb' => 'Admin',
    'admin_dashboard_heading' => 'Papan Pemuka Admin',

    // Main dashboard master link names (DashboardController@indexDashboard)
    'dashboard_company_link' => 'syarikat',
    'dashboard_location_link' => 'lokasi',
    'dashboard_unit_link' => 'unit',
    'dashboard_department_link' => 'jabatan',
    'dashboard_employee_link' => 'pekerja',
    'dashboard_contractor_link' => 'kontraktor',
    'dashboard_observation_link' => 'Pengurusan Pemerhatian',
    'dashboard_safety_meeting_link' => 'Mesyuarat Keselamatan',
    'dashboard_audit_plan_link' => 'pelan audit',
    'dashboard_inspection_link' => 'Pemeriksaan',
    'dashboard_general_permit_link' => 'Permit Am',
    'dashboard_policy_link' => 'polisi',
    'dashboard_safety_equipment_stock_link' => 'Stok Peralatan Keselamatan',
    'dashboard_chemical_stock_link' => 'Stok Kimia',
    'dashboard_waste_management_link' => 'pengurusan sisa',
    'dashboard_machine_link' => 'mesin',
    'dashboard_legal_compliance_link' => 'pematuhan undang-undang',
    'dashboard_document_link' => 'dokumen',
    'dashboard_monthly_incident_link' => 'Insiden Bulanan',

    // Static (non-masterLink) card labels
    'project_card_label' => 'Projek',
    'hira_card_label' => 'Hira',
    'incident_card_label' => 'Insiden',
    'hse_induction_card_label' => 'Jumlah Induksi HSE Jumlah',
    'visitor_induction_card_label' => 'Jumlah Induksi Pelawat',
    'hse_training_card_label' => 'Jumlah Latihan HSE',
    'toolbox_talk_card_label' => 'Jumlah Mesyuarat Toolbox Talk',
    'emergency_card_label' => 'Kecemasan',

    // Chart card titles
    'project_report_month_title' => 'Laporan Projek - Berdasarkan Bulan',
    'hira_report_month_title' => 'HIRA - Berdasarkan Bulan',
    'observation_report_month_title' => 'Laporan Pemerhatian - Berdasarkan Bulan',
    'incident_report_month_title' => 'Laporan Insiden - Berdasarkan Bulan',
    'training_calendar_title' => 'Kalendar Latihan',
    'audit_plan_report_month_title' => 'Pelan Audit - Berdasarkan Bulan',
    'inspection_report_month_title' => 'Laporan Pemeriksaan - Berdasarkan Bulan',
    'general_permit_report_month_title' => 'Permit Am - Berdasarkan Bulan',
    'policy_report_month_title' => 'Laporan Polisi - Berdasarkan Bulan',
    'ppe_stock_report_month_title' => 'Laporan Stok PPE - Berdasarkan Bulan',
    'chemical_stock_report_month_title' => 'Laporan Stok Kimia - Berdasarkan Bulan',
    'waste_stoke_report_month_title' => 'Laporan Stok Sisa - Berdasarkan Bulan',
    'safety_meeting_report_month_title' => 'Mesyuarat Keselamatan - Berdasarkan Bulan',
    'machinery_report_month_title' => 'Laporan Jentera - Berdasarkan Bulan',
    'legal_compliance_report_month_title' => 'Laporan Pematuhan Undang-undang - Berdasarkan Bulan',
    'document_report_month_title' => 'Laporan Dokumen - Berdasarkan Bulan',
    'emergency_report_month_title' => 'Laporan Kecemasan - Berdasarkan Bulan',

    // Chart categories shared label (used for headerCategory in exports)
    'month' => 'Bulan',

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
    'observation_count_label' => 'Kiraan Pemerhatian',
    'audit_count_label' => 'Kiraan Audit',
    'inspection_count_label' => 'Kiraan Pemeriksaan',
    'general_permit_count_label' => 'Kiraan Permit Am',
    'policy_count_label' => 'Polisi',
    'equipment_stock_label' => 'Stok Peralatan',
    'chemical_stock_label' => 'Stok Kimia',
    'waste_label' => 'Sisa',
    'meeting_count_label' => 'Kiraan Mesyuarat',
    'machine_label' => 'Mesin',
    'hira_count_label' => 'Kiraan Hira',
    'legal_label' => 'Undang-undang',
    'document_label' => 'Dokumen',

    // Chart tooltip suffixes (exact original spacing/wording preserved,
    // including pre-existing missing-leading-space quirks)
    'projects_suffix' => ' Projek',
    'observation_suffix' => 'Pemerhatian',
    'incident_suffix' => ' insiden',
    'audit_plan_suffix' => 'Pelan Audit',
    'inspection_suffix' => ' Pemeriksaan',
    'general_permit_suffix' => 'Permit Am',
    'policy_suffix' => 'Polisi',
    'equipment_stock_suffix' => 'Stok Peralatan',
    'chemical_stock_suffix' => ' Stok Kimia',
    'waste_stoke_suffix' => 'Stok Sisa',
    'meeting_suffix' => 'Mesyuarat',
    'machine_suffix' => 'Mesin',
    'legal_suffix' => 'Undang-undang',
    'document_suffix' => 'Dokumen',
    'emergency_suffix' => ' Kecemasan',

    // Cascading location/unit/department dropdown placeholders (short form,
    // distinct from common.select_loc/select_unit/select_dept which include "Name")
    'select_location_short' => 'Pilih Lokasi',
    'select_unit_short' => 'Pilih Unit',
    'select_department_short' => 'Pilih Jabatan',

];