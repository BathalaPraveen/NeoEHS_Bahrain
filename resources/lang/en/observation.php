<?php
return [
    // =========================================================
    // Observation TYPE (Masters)
    // =========================================================
    'bbs_typ'           => 'Observation Type',
    'bbs_typ_list'      => 'Observation Type List',
    'add_bbs_type'      => 'Add Observation Type',
    'enter_bbs_typ'     => 'Enter Observation Type',
    'edit_bbs_typ'      => 'Edit Observation Type',
    'bbs_typ_req'       => 'Observation Type is required',
    'bbs_typ_exist'     => 'Observation Type already exists',
    'bbs_typ_details'   => 'Observation Type Details',
    'bbs_act_deletemsg' => 'Observation Type deleted successfully',
    // =========================================================
    // HSE CATEGORY (Masters)
    // =========================================================
    'hse_cat'          => 'HSE Category',
    'hse_cat_list'     => 'HSE Category List',
    'hse_cat_id'       => 'HSE Category ID',
    'add_hse'          => 'Add HSE Category',
    'enter_hse'        => 'Enter HSE Category',
    'hse_cat_des'      => 'HSE Category Description',
    'enter_hse_des'    => 'Enter HSE Category Description',
    'edit_hse'         => 'Edit HSE Category',
    'hse_req'          => 'HSE Category is required',
    'bbs_cat_exits'    => 'HSE Category already exists',
    'hse_details'      => 'HSE Category Details',
    'bbs_hse_deletemsg' => 'HSE Category deleted successfully',
    // =========================================================
    // MODULE — Page Titles & Breadcrumbs
    // =========================================================
    'bbs'              => 'Observation',
    'bbs_list'         => 'Observation List',
    'add_bbs'          => 'Add Observation',
    'edit_bbs'         => 'Edit Observation',
    'view_bbs'         => 'View Observation',
    'bbs_dashboard'    => 'Observation Dashboard',
    'bbs_dash_title'   => 'Observation Dashboard',
    'bbs_monthwise' => 'Observation Monthwise',
    'bbs_status' => 'Observation Status',
    'bbs_category_count' => 'Observation Category Count',
    // =========================================================
    // SECTION HEADERS
    // =========================================================
    'bbs_basic_details'        => 'HSE Observation Details',
    'bbs_details_section'      => 'Observation Details',
    'photo_details'            => 'Photo Details',
    'assign_log_details'       => 'Assign / Re-Assign Log Details',
    'assign_details'           => 'Assign Details',
    'action_taken_log_details' => 'Action Taken Log Details',
    'verifier_approval_log'    => 'Verifier Approval Log Details',
    'approver_approval_log'    => 'Approver - Approval Log Details',
    // =========================================================
    // BASIC DETAIL FIELDS
    // =========================================================
    'obs_id'            => 'Observation ID',
    'hse_bbs'           => 'Observation Reporter',
    'reporter_id'       => 'Reporter ID',
    'reported_datetime' => 'Reported Date and Time',
    'role_id' => 'Role ID',
    'position_id' => 'Position ID',
    // =========================================================
    // Observation DETAIL FIELDS
    // =========================================================
    'date_of_bbs'  => 'Date of Observation',
    'obs_type'     => 'Observation Type',
    'risk_rating'  => 'Risk Rating',
    // 'obs_desc'     => 'Observation Description',
    'bbs_description' => 'Observation Description',
    // =========================================================
    // SELECT / PLACEHOLDER OPTIONS
    // =========================================================
    'select_hse_category'       => 'Select HSE Category',
    'select_bbs_type'           => 'Select Observation Type',
    'select_risk_rating'        => 'Select Risk Rating',
    'select_project'            => 'Select Project',
    'select_responsible_person' => 'Select Responsible Person',
    'select_status'             => 'Select Status',
    'select_main_status'        => 'Select Main Status',
    // =========================================================
    // LIST — FILTER / TABLE LABELS
    // =========================================================
    'responsible_person'     => 'Responsible Person',
    'main_status'            => 'Main Status',
    'reported_date_time_col' => 'Reported Date & Time',
    'target_date_ca'         => 'Target Date for CA',
    // =========================================================
    // RISK RATING VALUES
    // =========================================================
    'risk_low'    => 'Low',
    'risk_medium' => 'Medium',
    'risk_high'   => 'High',
    'risk_unknown' => 'Unknown',
    // =========================================================
    // IMAGE / ATTACHMENT
    // =========================================================
    'image_upload'        => 'Image Upload',
    'upload_attachment'   => 'Upload Attachment',
    'allowed_image_files' => 'Allowed files: JPG, JPEG, PNG',
    'uploaded_files'      => 'Uploaded Files',
    'pdf_file'            => 'PDF File',
    'document_link'       => 'Document',
    // =========================================================
    // ASSIGN SECTION FIELDS
    // =========================================================
    'assigned_by'                  => 'Assigned By',
    'assigned_persons_role'        => 'Assigned Person\'s Role',
    'assigned_persons_designation' => 'Assigned Person\'s Designation',
    'assigned_date_time'           => 'Assigned Date & Time',
    'reason_for_assign'            => 'Reason for Assign',
    'enter_reason_for_assign'      => 'Enter Reason for Assign',
    // =========================================================
    // ACTION TAKEN SECTION FIELDS
    // =========================================================
    'assignee_name'        => 'Assignee Name',
    'assignee_role'        => 'Assignee Role',
    'assignee_designation' => 'Assignee Designation',
    'submitted_date'       => 'Submitted Date',
    'desc_by_assignee'     => 'Description entered by Assignee',
    'enter_action_desc'    => 'Enter Action Description',
    // =========================================================
    // APPROVAL SECTION FIELDS
    // =========================================================
    'appr_rej_date_time'     => 'Approved/Rejected Date & Time',
    'approved_rejected_by'   => 'Approved/Rejected By',
    'ca_completed_by'        => 'CA Completed By',
    'rejected_for_reason'    => 'Rejected for Reason',
    'approved_reason'        => 'Approved Reason',
    'enter_approval_remarks' => 'Enter Approval Remarks',
    'enter_rejection_reason' => 'Enter Rejection Reason',
    // =========================================================
    // STATUS LABELS
    // =========================================================
    'status_approved' => 'Approved',
    'status_rejected' => 'Rejected',
    'closure_pct'     => 'Closure Percentage',
    // =========================================================
    // DASHBOARD CHART LABELS
    // =========================================================
    'chart_monthly'          => 'Observation Report - Based on Months',
    'chart_status'           => 'Observation Report - Based on Status',
    'chart_category_monthly' => 'Observation Category Report - Based on Months',
    // =========================================================
    // VALIDATION MESSAGES
    // =========================================================
    'obs_cat_req'        => 'Please select HSE Category',
    'obs_date_req'       => 'Please select Date of Observation',
    'obs_type_req'       => 'Please select Observation Type',
    'obs_risk_req'       => 'Please select Risk Rating',
    'obs_desc_req'       => 'Please enter Observation Description',
    'obs_desc_min'       => 'Minimum 5 characters required',
    'obs_desc_max'       => 'Maximum 600 characters allowed',
    'obs_image_req'      => 'Please upload image',
    // Store / Update validation messages
    'val_company_req'    => 'Company Name is required.',
    'val_location_req'   => 'Location Name is required.',
    'val_unit_req'       => 'Unit Name is required.',
    'val_dept_req'       => 'Department Name is required.',
    'val_project_req'    => 'Project is required.',
    'val_hse_cat_req'    => 'HSE Category is required.',
    'val_obs_date_req'   => 'Date of Observation is required.',
    'val_obs_type_req'   => 'Observation Type is required.',
    'val_obs_desc_req'   => 'Observation Description is required.',
    'val_obs_desc_max'   => 'Observation Description must not exceed 1000 characters.',
    'val_obs_desc_min'   => 'Observation Description atleast 5 characters',
    // saveStatus validation
    'val_risk_req'         => 'Risk Rating is required.',
    'val_assignee_req'     => 'Assignee is required.',
    'val_target_date_req'  => 'Target Date is required.',
    'val_remarks_req'      => 'Remarks is required.',
    // saveCADetails validation
    'val_ca_desc_req'      => 'Description is required.',
    // saveApproveDetails / saveFinalApproveDetails validation
    'val_approve_desc_req' => 'Description is required.',
    // =========================================================
    // CONFIRMATION / SWEETALERT MESSAGES
    // =========================================================
    'submit_confirm_msg'   => 'Do you want to submit this form?',
    'draft_confirm_title'  => 'Save as Draft?',
    'draft_confirm_msg'    => 'Do you want to save this form as draft?',
    'assign_confirm_msg'   => 'Do you want to assign this observation?',
    'action_confirm_msg'   => 'Do you want to submit the action taken?',
    'bbs_approve_msg'      => 'Do you want to approve this Observation?',
    'bbs_reject_msg'       => 'Do you want to reject this Observation?',
    'delete_bbs_msg'       => 'Do you want to delete this Observation?',
    'update_bbs_msg'       => 'Do you want to update this Observation?',
    'bbs_inactive_msg'     => 'Do you want to In-Activate this Observation?',
    'bbs_active_msg'       => 'Do you want to Activate this Observation?',
    // =========================================================
    // SUCCESS / INFO MESSAGES
    // =========================================================
    'bbs_add_success'        => 'Observation created successfully!',
    'bbs_update_success'     => 'Observation updated successfully!',
    'bbs_delete_success'     => 'Observation deleted successfully!',
    'bbs_draft_saved'        => 'Draft saved successfully!',
    'bbs_approved_success'   => 'Observation approved successfully!',
    'bbs_rejected_success'   => 'Observation rejected successfully!',
    'bbs_assign_success'     => 'Observation assigned successfully!',
    'bbs_action_success'     => 'Action taken submitted successfully!',
    'bbs_status_updated'     => 'Your data has been Updated successfully!',
    'bbs_ca_updated'         => 'Your data has been updated successfully!',
    'bbs_overdue_processed'  => 'Overdue Observation processed successfully!',
    // =========================================================
    // ERROR / WARNING MESSAGES
    // =========================================================
    'no_data_found'        => 'No data found',
    'please_try_later'     => 'Please try after some time',
    'something_went_wrong' => 'Something went wrong, Please try after sometimes!',
    'something_went_wrong_retry' => 'Something went wrong. Please try again.',
    'something_went_wrong_later' => 'Something went wrong. Please try again later.',
    'something_went_wrong_ca'    => 'Something went wrong, Please try again later!',
    // =========================================================
    // FILE UPLOAD MESSAGES
    // =========================================================
    'file_upload_invalid'   => 'Only image and PDF files are allowed',
    'file_upload_size'      => 'File size exceeds the limit',
    'no_images_uploaded'    => 'No images uploaded.',
    // =========================================================
    // DELETE MESSAGES
    // =========================================================
    'bbs_deleted_success'   => 'Observation deleted successfully',
    // =========================================================
    // NOTIFICATION MESSAGES
    // =========================================================
    'notif_bbs_created'                   => 'New Observation has been created',
    'notif_bbs_updated'                   => 'Observation has been updated',
    'notif_ca_assigned'                   => 'Activity of the CA has been assigned',
    'notif_waiting_verifier'              => 'Waiting for Verifier approve',
    'notif_verifier_approved'             => 'Verifier has "Approved" the action item and is "Waiting for Approver Approval."',
    'notif_verifier_rejected'             => 'Verifier has "Rejected"',
    'notif_verifier_approved_suffix'      => 'Approved and is Waiting for Approver Approval',
    'notif_verifier_rejected_suffix'      => 'Rejected',
    'notif_approver_approved'             => 'Approver has been "Approved" the action item and "Closed" the Observation',
    'notif_approver_rejected'             => 'Approver has been "Rejected"',
    'notif_approver_approved_suffix'      => 'Approved and Closed',
    'notif_approver_rejected_suffix'      => 'Rejected',
    'notif_bbs_overdue'                   => 'The Observation is overdue. Please update the target date.',
    // Dashboard
    'dashboard_bbs_series_name'           => 'Observation',
    // =========================================================
    // PDF EXPORT
    // =========================================================
    'bbs_pdf'           => 'Observation PDF',
    'observation_pdf'   => 'Observation PDF',
    'obs_details_title' => 'OBSERVATION DETAILS',
    'bbs_report_title'  => 'Observation Report',
    'bbs_details_title' => 'Observation Details',
    'filename_bbs'      => 'Observation',
    'filename_obs'      => 'observation',
    // =========================================================
    // EMAIL TEMPLATES
    // =========================================================
    'email_obs_details'        => 'Observation Details',
    'email_ca_details'         => 'CA Details',
    'email_supervisor_details' => 'Supervisor Assigned Details',
    'email_epc_approval'       => 'EPC E&S Manager Approval Details',
    'email_pc_approval'        => 'PC/OE - HSSE Manager Approval Details',
    'epc'                     => 'EPC',
    'category_type'           => 'Category Type',
    'target_date_ca_complete' => 'Target Date to complete CA',
    'desc_by_assigner'        => 'Description entered by Assigner',
    'desc_by_approver'        => 'Description entered by Approver',
    'desc_by_final_approver'  => 'Description entered by Final Approver',
    'view_btn'                => 'View',
    // notification messages
    'new_bbs_created' => ' has created a New Observation on ',
    'reported_datetime_msg' => ' and Reported Date & Time ',
    'bbs_updated_text' => ' has updated a Observation on ',
    'ca_assigned_text' => ' has been assigned CA to ',
    'ca_target_date_text' => ' and Target Date to complete CA ',
    'verifier_waiting_text' => ' Verifier has been waiting to approve',
    'overdue_bbs_text' => 'An overdue Observation reported by ',
    'assigned_to_text' => ' was assigned to ',
    'previous_target_date_text' => '. The previous target date was ',
    'update_target_date_text' => '. Please update the target date and reassign the employee.',
    // CSV Export Headers
    'csv_month' => 'Month',
    'csv_bbs_count' => 'Observation Count',
    'csv_status' => 'Status',
    'csv_count' => 'Count',
    'csv_hse_category' => 'HSE Category',
    'csv_risk_rating' => 'Risk Rating',
    'csv_reported_date' => 'Reported Date',
    'csv_reporter' => 'Reporter',
    'csv_assignee' => 'Assignee',
    'csv_target_date' => 'Target Date',
    'assignee_req' => 'Select Assignee',
    'remarks_req'  => 'Remarks required',
    'epc_es_manager_approval_subject' => 'EPC E&S Manager has been waiting to approve, details are as follows :',
    'new_observation_created_subject' => 'New Observation has been created, details are as follows :',
    'epc_es_manager_approved_waiting_hse_approval_subject' => 'EPC E&S Manager has been "Approved" the action item and "Waiting for HSE Manager Approval" and the Observation details are as follows:',
    'epc_es_manager_rejected_action_item_subject' => 'EPC E&S Manager has been "Rejected" the action item :',
    'hsse_manager_approved_closed_observation_subject' => 'PC/OE - HSSE Manager has been "Approved" the action item and "Closed" the Observation, details are as follows:',
    'hsse_manager_rejected_action_item_subject' => 'PC/OE - HSSE Manager has been "Rejected" the action item :',
    'ca_activity_assigned_subject' => 'Activity of the CA has been assigned, details are as follows :',
    'drafted' => 'Drafted',
    'waiting_for_supervisor_action' => 'Waiting for Supervisor Action',
    'observation_closed' => 'Observation Closed',
    'epc_es_manager_approval' => 'EPC E&S Manager Approval',
    'epc_es_manager_rejected' => 'EPC E&S Manager Rejected',
    'pc_oe_hsse_manager_approval' => 'PC/OE - HSSE Manager Approval',
    'pc_oe_hsse_manager_rejected' => 'PC/OE - HSSE Manager Rejected',
    'overdue' => 'Overdue',
    'pending' => 'Pending',
];
