<?php

return [

    /*
    |--------------------------------------------------------------------------
    | HIRA (Hazard Identification & Risk Assessment) Language File
    |--------------------------------------------------------------------------
    */

    // -------------------------------------------------------------------------
    // Page Titles / Headings
    // -------------------------------------------------------------------------
    'hira_dashboard'                => 'HIRA Dashboard',
    'hira_management'               => 'HIRA Management',
    'hira_management_pdf'           => 'HIRA Management PDF',
    'hira_list'                     => 'HIRA List',
    'hira_form_add'                 => 'HIRA Form Add',
    'hira_edit_form'                => 'HIRA Edit Form',
    'hira_form'                     => 'HIRA Form',
    'hira_view'                     => 'HIRA View',
    'hira_details'                  => 'Hira Details',
    'hira_breadcrumb'               => 'HIRA',
    'master'                        => 'Master',

    'atar_management_view'          => 'ATAR[HIRA] Management View',
    'atar_management'               => 'ATAR[HIRA] Management',
    'atar_list'                     => 'HIRA ATAR List',
    'atar_id'                       => 'ATAR[HIRA] ID',
    'hira_atar_id'                  => 'HIRA ATAR ID',
    'hira_atar_details'             => 'HIRA ATAR Details',
    'hira_atar_ca_details'          => 'Hira Atar CA Details',
    'view_hira_atar'                => 'View Hira Atar',
    'hira_atar_ca_assigned_details' => 'Hira Atar CA Assigned Details',

    'risk_matrix_list'              => 'Risk Matrix List',
    'add_risk_matrix'                => 'Add Risk Matrix',
    'edit_risk_matrix'               => 'Edit Risk Matrix',
    'risk_matrix'                    => 'Risk Matrix',
    'risk_assessment_report'         => 'Risk Assessment Report',

    'approval_details'              => 'Approval Details',
    'basic_details'                 => 'Basic Details',
    'final_approval'                => 'Final Approval',
    'reviewer_approval'             => 'Reviewer Approval',
    'reviewer_approval_details'     => 'Reviewer Approval Details',
    'verifier_approval'             => 'Verifier Approval',

    'hira_based_on_months'          => 'HIRA - Based on Months',
    'hira_based_on_status'          => 'HIRA - Based on Status',
    'hira_atar_based_on_month'      => 'HIRA ATAR - Based on Month',
    'hira_atar_based_on_status'     => 'HIRA ATAR - Based on Status',
    'hira_report_based_on_likelihood' => 'HIRA Report - Based on Likelihood',
    'hira_report_based_on_severity' => 'HIRA Report - Based on Severity',

    // -------------------------------------------------------------------------
    // Field Labels
    // -------------------------------------------------------------------------
    'label_hira_id'                 => 'Hira ID',
    'label_atar_hira_id'            => 'ATAR[HIRA] ID',
    'label_recommendations'         => 'Recommendations',
    'label_target_date_for_ca'      => 'Target Date for CA',
    'label_target_date_complete_ca' => 'Target Date to complete CA',
    'label_description_assigner'    => 'Description Entered by Assigner',
    'label_description_reviewer'    => 'Description entered by Reviewer',
    'label_description_verifier'    => 'Description entered by Verifier',
    'label_reviewed_by'             => 'Reviwed By',
    'label_reviewer'                => 'Reviwer',
    'label_verified_by'             => 'Verified By',
    'label_likelihood'              => 'Likelihood',
    'label_severity'                => 'Severity',
    'label_risk_rate'               => 'Risk Rate',
    'label_choose_color_code'       => 'Choose Color Code',
    'label_doc_no'                  => 'Doc No',
    'label_issue_no'                => 'Issue No',
    'label_issue_date'              => 'Issue Date',
    'label_revision_no'             => 'Revision No',
    'label_revision_date'           => 'Revision Date',
    'label_hse_observer'            => 'HSE Observer',
    'label_review_by'               => 'Review By',
    'label_responsible_person'      => 'Responsible Person',
    'label_activity_details'        => 'Activity Details',
    'label_select_company'          => 'Select Company',
    'label_approved_reject_by'      => 'Approved/Reject By',
    'label_approved_reject_designation_by' => 'Approved/Reject Designation By',
    'label_approved_reject_role_by' => 'Approved/Reject Role By',
    'label_approved_rejected_date_time' => 'Approved/Rejected Date & Time',
    'label_approved_rejected_by'    => 'Approved/Rejected By',
    'label_approved_rejected_status' => 'Approved/Rejected Status',
    'label_position_id'             => 'Position ID',
    'label_role_id'                 => 'Role ID',
    'label_reporter_id'             => 'Reporter ID',

    // Table headers (HIRA risk grid)
    'label_hazard'                  => 'Hazard',
    'label_risk_level'              => 'Risk Level',
    'label_latest_action'           => 'Latest Action Details',
    'label_required_action'         => 'Required Action',
    'label_recommendation_atar'     => 'Recommendation (ATAR)',
    'label_send_to_atar'            => 'Send to ATAR',
    'abbr_severity'                 => 'S',
    'abbr_likelihood'               => 'L',
    'abbr_risk_rate'                => 'RR',

    // Select / dropdown options
    'select_reviewer'               => 'Select Reviewer',

    // Placeholder texts
    'placeholder_recommendation'    => 'Enter Recommendation',

    // -------------------------------------------------------------------------
    // Section Headers (Add/Edit form)
    // -------------------------------------------------------------------------
    'hse_observer_details'          => 'HSE Observer Details',
    'btn_add_row'                   => '+ Add Row',

    // -------------------------------------------------------------------------
    // JS / AJAX Validation Messages (Add/Edit risk form)
    // -------------------------------------------------------------------------
    'val_select_company'            => 'Select Company',
    'val_doc_no_required'           => 'Doc No is Required',
    'val_min_3_chars'               => 'Minimum 3 characters required',
    'val_max_25_chars'              => 'Maximum 25 characters allowed',
    'val_max_255_chars'             => 'Maximum 255 characters allowed',
    'val_review_by_required'        => 'Review By is Required',
    'val_activity_details_required' => 'Activity Details is Required',
    'val_issue_no_required'         => 'Issue No is Required',
    'val_min_chars_required'        => 'Minimum characters required',
    'val_issue_date_required'       => 'Issue Date required',
    'val_revision_no_required'      => 'Revision No is Required',
    'val_min_1_chars'               => 'Minimum 1 characters required',
    'val_revision_date_required'    => 'Revision Date is Required',
    'val_image_required'            => 'Image is required',
    'val_hira_no_required'          => 'HIRA No required',
    'val_activity_required'         => 'Activity required',
    'val_hazard_required'           => 'Hazard required',
    'val_select_severity'           => 'Select Severity',
    'val_select_likelihood'         => 'Select Likelihood',
    'val_select_recommendation'     => 'Select Recommendation',
    'val_select_send_to_atar'       => 'Select Send to ATAR',
    'val_latest_action_required'    => 'Latest Action required',
    'val_recommendation_required'   => 'Recommendation is required',
    'val_required_action_required'  => 'Required Action required',

    // -------------------------------------------------------------------------
    // Validation Messages
    // -------------------------------------------------------------------------
    'val_remarks_required'          => 'Remarks is required.',
    'val_description_required'      => 'Description is required.',
    'val_company_required'          => 'Company Name is required.',
    'val_department_required'       => 'Department Name is required.',
    'val_location_required'         => 'Location Name is required.',
    'val_unit_required'             => 'Unit Name is required.',
    'val_project_required'          => 'Project is required.',
    'val_likelihood_required'       => 'Please enter Likelihood',
    'val_severity_required'         => 'Please enter Severity',

    // -------------------------------------------------------------------------
    // Flash / Session Messages
    // -------------------------------------------------------------------------
    'overdue_atar_processed'        => 'Overdue HIRA ATAR processed successfully!',
    'data_not_found'                => 'Data not found',
    'something_went_wrong'          => 'Something went wrong',
    'something_went_wrong_retry'    => 'Something went wrong, Please try after sometimes!',
    'something_went_wrong_retry_later' => 'Something went wrong, Please try again later!',
    'something_went_wrong_try_again_later' => 'Something went wrong. Please try again later.',
    'something_went_wrong_try_again' => 'Something went wrong. Please try again.',

    // -------------------------------------------------------------------------
    // Notification / Email Messages
    // -------------------------------------------------------------------------
    'hira_created_notification'     => 'New Hira has been created',
    'hira_atar_created_notification' => 'New HIRA ATAR has been created',
    'hira_updated_notification'     => 'New Hira has been Updated',
    'hira_created_by'               => ':user has created a New Hira on :date and Reported Date & Time :datetime',
    'hira_atar_overdue_notification' => 'An overdue HIRA ATAR reported by :reporter was assigned to :assignee. The previous target date was :date. Please update the target date and reassign the employee.',
    'hira_atar_assigned_to'         => ':user has been assigned CA to :assignee and Target Date to complete CA :date',

    // -------------------------------------------------------------------------
    // SweetAlert / JS Confirmation Messages
    // -------------------------------------------------------------------------
    'swal_deleting'                 => 'Deleting...',
    'swal_risk_row_delete'          => 'This Risk row will be deleted.',
    'swal_will_be_removed'          => 'This will be removed.',
    'swal_please_wait'              => 'Please wait..',

    // -------------------------------------------------------------------------
    // PDF / Excel File Names
    // -------------------------------------------------------------------------
    'hira_atar_pdf_filename'        => 'Hira_Atar_Details.pdf',
    'hira_management_pdf_filename'  => 'hira_management.pdf',
    'hira_management_pdf_filename_capital' => 'Hira_Management.pdf',
    'risk_matrix_pdf_filename'      => 'Risk Matrix.pdf',

    'view_hira' => 'View HIRA',
    'no_risk_records_found' => 'No risk records found.',
    'risk_details' => 'Risk Details',
    'final_approval_details' => 'Final Approval Details',

    'assign_reassign_log_details' => 'Assign / Re-Assign Log Details',
    'assign_details' => 'Assign Details',
    'assigned_person_role' => "Assigned Person's Role",
    'assigned_person_designation' => "Assigned Person's Designation",
    'assigned_date_time' => 'Assigned Date & Time',
    'reason_for_assign' => 'Reason for Assign',
    'action_taken_log_details' => 'Action Taken Log Details',
    'assignee_name' => 'Assignee Name',
    'assignee_role' => 'Assignee Role',
    'assignee_designation' => 'Assignee Designation',
    'submitted_date' => 'Submitted Date',
    'description_entered_by_assignee' => 'Description entered by Assignee',
    'uploaded_images' => 'Uploaded Images',
    'status_details' => 'Status Details',
    'action_taken' => 'Action Taken',
    'atar_hira_management_list' => 'ATAR[HIRA] Management List',
    'atar_hira_management_view' => 'ATAR[HIRA] Management View',
    'unknown' => 'Unknown',
    'hira_atar_list' => 'HIRA ATAR List',
    'no_images_uploaded' => 'No images uploaded.',
    'doct_ty_pdf' => 'Document Type PDF',
    'val_risk_combination_exists' => 'This Severity and Likelihood combination already exists.',
    'hira_based_months' => 'HIRA - Based on Months',
    'hira_based_status' => 'HIRA - Based on Status',
    'hira_report_likelihood' => 'HIRA Report - Based on Likelihood',
    'hira_report_severity' => 'HIRA Report - Based on Severity',
    'hira_atar_based_month' => 'HIRA ATAR - Based on Month',
    'hira_atar_based_status' => 'HIRA ATAR - Based on Status',
    'select_status' => 'Select Status',
    'status_low' => 'Low',
    'status_moderate' => 'Moderate',
    'status_high' => 'High',
    'select_recommendation_atar' => 'Select Recommendation (ATAR)',
    'hira_atar_created_by' => ':user created a HIRA ATAR on :date (HIRA: :hira)',
    'hira_updated_by' => ':user has updated Hira on :date and Reported Date & Time :datetime',
    'reviewer_approved_waiting_verifier' => 'Reviewer has been Approved the HIRA - :id and is waiting for Verifier Approval.',
    'reviewer_rejected_hira' => 'Reviewer has rejected the HIRA',
    'approved_waiting_verifier' => 'Approved and waiting for Verifier Approval',
    'verifier_approved_completed' => 'Verifier has approved the HIRA - :id and HIRA completed.',
    'verifier_rejected_hira' => 'Verifier has rejected the HIRA',
    'approved_hira_completed' => 'Approved and Hira Completed',
    'hazard_deleted_successfully' => 'Hazard deleted successfully',
    'latest_action_deleted_successfully' => 'Latest action deleted successfully',
    'required_action_deleted_successfully' => 'Required action deleted successfully',
    'risk_row_not_found' => 'Risk row not found',
    'risk_row_deleted_successfully' => 'Risk row deleted successfully',
    'label_select_severity' => 'Select Severity',
    'label_select_likelihood' => 'Select Likelihood',
    'activity_ca_assigned' => 'Activity CA Assigned',
    'activity_ca_assigned_message' => ':assigner has been assigned CA to :assignee and Target Date to complete CA :date',
    'verifier_waiting_message' => ':assigner has been assigned CA to :assignee and Target Date to complete CA :date. Verifier has been waiting to approve',
    'atar_approved_message' => ':user has approved ATAR and Approved Date and Time: :date',
    'atar_rejected_message' => ':user has rejected ATAR and Rejected Date and Time: :date',
    'risk_matrix_deleted_successfully' => 'Risk Matrix deleted successfully',
    'severity_rating' => 'Severity Rating',
    'likelihood_rating' => 'Likelihood Rating',
    'risk_rating' => 'Risk Rating',
    'atar' => 'ATAR',
    'atar_closed_subject' => '"Approved" the action item and "Closed" the Hira ATAR, details are as follows:',
    'atar_rejected_subject' => '"Rejected" the action item :',
    'activity_ca_assigned_subject' => 'Activity of the CA has been assigned, details are as follows :',
    'hira_atar_pending_subject' => 'Hira Atar Approval has been Pending, details are as follows :',
    'atar_status_subject' => 'ATAR :status - Details',
    'atar_overdue_subject' => 'The HIRA ATAR is overdue, details are as follows :',
    'reviewer_approved_subject' => 'Reviewer has been "Approved" the action item and "Waiting for Verifier Approval" and the Hira details are as follows:',
    'reviewer_rejected_subject' => 'Reviewer has been "Rejected" the action item :',
    'new_hira_atar_created_subject' => 'New HIRA ATAR has been created, details are as follows :',
    'new_hira_created_subject' => 'New Hira has been created, details are as follows :',
    'verifier_approved_subject' => 'Verifier has been "Approved" the action item and "Closed" the Hira, details are as follows:',
    'verifier_rejected_subject' => 'Verifier has been "Rejected" the action item :',
    'new_hira_updated_subject' => 'New Hira has been Updated, details are as follows :',
];