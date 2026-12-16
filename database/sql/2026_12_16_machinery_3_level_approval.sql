-- =====================================================================
-- Machinery Management: 3-level approval (Reviewer -> Verifier -> Approver)
-- Applies to Machinery Maintenance Schedule approvals (machinery_schedule).
--
-- Permission follows Project Management / Inspection / Audit: any user
-- holding the stage role in PERMIS (reviewer / verifier / approve) may act,
-- and all active holders of that role are notified. A rejection returns the
-- schedule one stage back (to the assigned Engineer on Reviewer reject).
--
-- Status ids match MACH_SCHE_STATUS and log types match MACH_SCHE_LOG_TYPE
-- in AppServiceProvider. Re-running is safe.
-- =====================================================================

UPDATE `mach_sche_main_status`
SET `status_text` = '<label class=''btn btn-xs btn-warning''>Waiting For Reviewer Approval</label>',
    `updated_on` = NOW()
WHERE `status_id` = 3;

UPDATE `mach_sche_main_status`
SET `status_text` = '<label class=''btn btn-xs btn-danger''>Reviewer Rejected</label>',
    `updated_on` = NOW()
WHERE `status_id` = 6;

INSERT INTO `mach_sche_main_status` (`status_id`, `status_text`, `created_on`, `updated_on`, `status`, `trash`)
SELECT * FROM (
    SELECT 7 AS `status_id`, '<label class=''btn btn-xs btn-info''>Waiting For Verifier Approval</label>' AS `status_text`, NOW() AS `created_on`, NOW() AS `updated_on`, 1 AS `status`, 'NO' AS `trash`
    UNION ALL SELECT 8,  '<label class=''btn btn-xs btn-danger''>Verifier Rejected</label>', NOW(), NOW(), 1, 'NO'
    UNION ALL SELECT 9,  '<label class=''btn btn-xs btn-primary''>Waiting For Approver Approval</label>', NOW(), NOW(), 1, 'NO'
    UNION ALL SELECT 10, '<label class=''btn btn-xs btn-danger''>Approver Rejected</label>', NOW(), NOW(), 1, 'NO'
) AS `new_status`
WHERE NOT EXISTS (
    SELECT 1 FROM `mach_sche_main_status` s WHERE s.`status_id` = `new_status`.`status_id`
);
