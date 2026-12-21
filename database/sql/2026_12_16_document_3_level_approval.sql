-- =====================================================================
-- Document Management (Manage Document): 3-level approval
-- (Reviewer -> Verifier -> Approver)
--
-- Role permissions use DOCPERM in AppServiceProvider (reviewer / verifier / approve).
-- A rejection returns the document one stage back (to the Reporter/Admin for
-- editing on Reviewer reject). Approved status_id = 2 is preserved so
-- Assign Document continues to list approved documents cleanly.
-- Re-running is safe.
-- =====================================================================

UPDATE `document_main_status`
SET `status_text` = '<label class=''btn btn-xs btn-warning''>Waiting For Reviewer Approval</label>',
    `updated_at` = NOW()
WHERE `status_id` = 1;

UPDATE `document_main_status`
SET `status_text` = '<label class=''btn btn-xs btn-danger''>Reviewer Rejected</label>',
    `updated_at` = NOW()
WHERE `status_id` = 3;

INSERT INTO `document_main_status` (`status_id`, `status_text`, `status`, `trash`, `created_at`, `updated_at`)
SELECT * FROM (
    SELECT 4 AS `status_id`, '<label class=''btn btn-xs btn-info''>Waiting For Verifier Approval</label>' AS `status_text`, 1 AS `status`, 'NO' AS `trash`, NOW() AS `created_at`, NOW() AS `updated_at`
    UNION ALL SELECT 5, '<label class=''btn btn-xs btn-danger''>Verifier Rejected</label>', 1, 'NO', NOW(), NOW()
    UNION ALL SELECT 6, '<label class=''btn btn-xs btn-primary''>Waiting For Approver Approval</label>', 1, 'NO', NOW(), NOW()
    UNION ALL SELECT 7, '<label class=''btn btn-xs btn-danger''>Approver Rejected</label>', 1, 'NO', NOW(), NOW()
) AS `new_status`
WHERE NOT EXISTS (
    SELECT 1 FROM `document_main_status` s WHERE s.`status_id` = `new_status`.`status_id`
);
