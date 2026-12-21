-- =====================================================================
-- Inspection Management: 3-level approval (Reviewer -> Verifier -> Approver)
-- Applies to the main Inspection and to Inspection ATAR items.
--
-- Permission follows Project Management: no employees are stored per stage.
-- Any user holding the stage role in PERMIS (reviewer / verifier / approve)
-- may act, and all holders of that role are notified.
--
-- All changes are additive; re-running is safe on MariaDB 10.0.2+.
-- =====================================================================

-- Approval history for the main inspection
CREATE TABLE IF NOT EXISTS `insp_monthly_main_approval_log_flow` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `fk_ins_auto_id` INT(11) NOT NULL,
    `approval_type_id` TINYINT(4) NOT NULL COMMENT '6=Reviewer Approved, 7=Reviewer Rejected, 11=Verifier Approved, 10=Verifier Rejected, 3=Approver Approved, 12=Approver Rejected',
    `approver_login_id` INT(11) NOT NULL,
    `approver_role_id` INT(11) DEFAULT NULL,
    `approver_des_id` INT(11) DEFAULT NULL,
    `remarks` TEXT DEFAULT NULL,
    `action_datetime` DATETIME NOT NULL,
    `status` TINYINT(4) NOT NULL DEFAULT 1,
    `trash` VARCHAR(10) NOT NULL DEFAULT 'NO',
    `created_by` INT(11) DEFAULT NULL,
    `updated_by` INT(11) DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_main_ins_log` (`fk_ins_auto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Status labels (shared by main inspection and ATAR); ids match INSP_STATUS in AppServiceProvider
-- Previous labels: 3 'Inspection Closed', 5 'Waiting for Approval', 7 ' CA Rejected', 10 'PC/OE - HSSE Manager Rejected'
UPDATE `insp_monthly_main_status_flow` SET `status_text` = '<label class="btn btn-xs btn-success">Approved & Closed</label>' WHERE `status_id` = 3;
UPDATE `insp_monthly_main_status_flow` SET `status_text` = '<label class="btn btn-xs btn-warning">Waiting for Reviewer Approval</label>' WHERE `status_id` = 5;
UPDATE `insp_monthly_main_status_flow` SET `status_text` = '<label class="btn btn-xs btn-danger">Reviewer Rejected</label>' WHERE `status_id` = 7;
UPDATE `insp_monthly_main_status_flow` SET `status_text` = '<label class="btn btn-xs btn-danger">Verifier Rejected</label>' WHERE `status_id` = 10;

INSERT INTO `insp_monthly_main_status_flow` (`status_id`, `status_text`, `created_on`, `updated_on`, `trash`)
SELECT * FROM (
    SELECT 6 AS `status_id`, '<label class="btn btn-xs btn-info">Waiting for Verifier Approval</label>' AS `status_text`, NOW() AS `created_on`, NOW() AS `updated_on`, 'NO' AS `trash`
    UNION ALL SELECT 11, '<label class="btn btn-xs btn-primary">Waiting for Approver Approval</label>', NOW(), NOW(), 'NO'
    UNION ALL SELECT 12, '<label class="btn btn-xs btn-danger">Approver Rejected</label>', NOW(), NOW(), 'NO'
    UNION ALL SELECT 13, '<label class="btn btn-xs btn-success">Inspection Closed</label>', NOW(), NOW(), 'NO'
) AS `new_status`
WHERE NOT EXISTS (
    SELECT 1 FROM `insp_monthly_main_status_flow` s WHERE s.`status_id` = `new_status`.`status_id`
);
