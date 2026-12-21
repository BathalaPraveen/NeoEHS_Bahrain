<?php

return [

    // Page / breadcrumb / heading
    'admin_dashboard_title' => 'Tableau de bord Admin',
    'admin_breadcrumb' => 'Admin',
    'admin_dashboard_heading' => 'Tableau de bord Admin',

    // Main dashboard master link names (DashboardController@indexDashboard)
    'dashboard_company_link' => 'entreprise',
    'dashboard_location_link' => 'lieu',
    'dashboard_unit_link' => 'unité',
    'dashboard_department_link' => 'département',
    'dashboard_employee_link' => 'employé',
    'dashboard_contractor_link' => 'sous-traitant',
    'dashboard_observation_link' => 'Gestion des observations',
    'dashboard_safety_meeting_link' => 'Réunion de sécurité',
    'dashboard_audit_plan_link' => "plan d'audit",
    'dashboard_inspection_link' => 'Inspection',
    'dashboard_general_permit_link' => 'Permis général',
    'dashboard_policy_link' => 'politique',
    'dashboard_safety_equipment_stock_link' => "Stock d'équipements",
    'dashboard_chemical_stock_link' => 'Stock de produits chimiques',
    'dashboard_waste_management_link' => 'gestion des déchets',
    'dashboard_machine_link' => 'machine',
    'dashboard_legal_compliance_link' => 'conformité légale',
    'dashboard_document_link' => 'document',
    'dashboard_monthly_incident_link' => 'Incident mensuel',

    // Static (non-masterLink) card labels
    'project_card_label' => 'Projet',
    'hira_card_label' => 'Risque',
    'incident_card_label' => 'Incident',
    'hse_induction_card_label' => 'Total Induction HSE',
    'visitor_induction_card_label' => 'Total Induction des visiteurs',
    'hse_training_card_label' => 'Total Formation HSE',
    'toolbox_talk_card_label' => 'Total réunion Toolbox Talk',
    'emergency_card_label' => 'Urgence',

    // Chart card titles
    'project_report_month_title' => 'Rapport de projet - Par mois',
    'hira_report_month_title' => 'Risque - Par mois',
    'observation_report_month_title' => "Rapport d'observation - Par mois",
    'incident_report_month_title' => "Rapport d'incidents - Par mois",
    'training_calendar_title' => 'Calendrier de formation',
    'audit_plan_report_month_title' => "Plan d'audit - Par mois",
    'inspection_report_month_title' => "Rapport d'inspection - Par mois",
    'general_permit_report_month_title' => 'Permis général - Par mois',
    'policy_report_month_title' => 'Rapport de politique - Par mois',
    'ppe_stock_report_month_title' => 'Rapport de stock d\'équipements - Par mois',
    'chemical_stock_report_month_title' => 'Rapport de stock de produits chimiques - Par mois',
    'waste_stoke_report_month_title' => 'Rapport de stock de déchets - Par mois',
    'safety_meeting_report_month_title' => 'Réunion de sécurité - Par mois',
    'machinery_report_month_title' => 'Rapport sur les machines - Par mois',
    'legal_compliance_report_month_title' => 'Rapport de conformité légale - Par mois',
    'document_report_month_title' => 'Rapport de documents - Par mois',
    'emergency_report_month_title' => "Rapport d'urgence - Par mois",

    // Chart categories shared label (used for headerCategory in exports)
    'month' => 'Mois',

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
    'observation_count_label' => "Nombre d'observations",
    'audit_count_label' => "Nombre d'audits",
    'inspection_count_label' => "Nombre d'inspections",
    'general_permit_count_label' => 'Nombre de permis généraux',
    'policy_count_label' => 'Politique',
    'equipment_stock_label' => "Stock d'équipements",
    'chemical_stock_label' => 'Stock de produits chimiques',
    'waste_label' => 'Déchets',
    'meeting_count_label' => 'Nombre de réunions',
    'machine_label' => 'Machine',
    'hira_count_label' => 'Nombre de risques',
    'legal_label' => 'Juridique',
    'document_label' => 'Document',

    // Chart tooltip suffixes (exact original spacing/wording preserved,
    // including pre-existing missing-leading-space quirks)
    'projects_suffix' => ' Projets',
    'observation_suffix' => 'Observation',
    'incident_suffix' => ' incident',
    'audit_plan_suffix' => "Plan d'audit",
    'inspection_suffix' => ' Inspection',
    'general_permit_suffix' => 'Permis général',
    'policy_suffix' => 'Politique',
    'equipment_stock_suffix' => "Stock d'équipements",
    'chemical_stock_suffix' => ' Stock de produits chimiques',
    'waste_stoke_suffix' => 'Stock de déchets',
    'meeting_suffix' => 'Réunion',
    'machine_suffix' => 'Machine',
    'legal_suffix' => 'Juridique',
    'document_suffix' => 'Document',
    'emergency_suffix' => ' Urgence',

    // Cascading location/unit/department dropdown placeholders (short form,
    // distinct from common.select_loc/select_unit/select_dept which include "Name")
    'select_location_short' => 'Sélectionner un lieu',
    'select_unit_short' => 'Sélectionner une unité',
    'select_department_short' => 'Sélectionner un département',

];