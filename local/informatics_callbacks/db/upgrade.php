<?php

defined('MOODLE_INTERNAL') || die();

/**
 * Leaves the self-assigned teacher role ('group') with only the site-wide
 * capabilities our own tools check in the system context. Course creation
 * keeps working through the role's allow override on a course category, and
 * everything inside a course comes from the role the creator gets there.
 */
function local_informatics_callbacks_restrict_teacher_role() {
    global $DB;

    $role = $DB->get_record('role', array('shortname' => 'group'));
    if (!$role) {
        return;
    }

    $keep = array(
        'moodle/ejudge_group:admin',
        'moodle/ejudge_monitor:admin',
        'local/course_templates:view',
    );

    // Without such an override teachers would not be able to create courses at all.
    $sql = "SELECT 1
              FROM {role_capabilities} rc
              JOIN {context} c ON c.id = rc.contextid
             WHERE rc.roleid = ? AND rc.capability = ? AND rc.permission = ? AND c.contextlevel = ?";
    $params = array($role->id, 'moodle/course:create', CAP_ALLOW, CONTEXT_COURSECAT);
    if (!$DB->record_exists_sql($sql, $params)) {
        throw new moodle_exception('generalexceptionmessage', 'error', '',
            "Allow moodle/course:create for the 'group' role on a course category, then run the upgrade again.");
    }

    $system = context_system::instance();
    $allowed = $DB->get_fieldset_select('role_capabilities', 'capability',
        'roleid = ? AND contextid = ? AND permission = ?', array($role->id, $system->id, CAP_ALLOW));
    $removed = array_values(array_diff($allowed, $keep));

    // Kept so that the change can be reverted with assign_capability().
    set_config('removedteachercapabilities', json_encode($removed), 'local_informatics_callbacks');

    foreach ($removed as $capability) {
        if (get_capability_info($capability)) {
            unassign_capability($capability, $role->id, $system->id);
        } else {
            // Left over from an uninstalled plugin; unassign_capability() would throw.
            $DB->delete_records('role_capabilities',
                array('roleid' => $role->id, 'contextid' => $system->id, 'capability' => $capability));
        }
    }
    $system->mark_dirty();
}

function xmldb_local_informatics_callbacks_upgrade($oldversion) {
    if ($oldversion < 2026113000) {
        local_informatics_callbacks_restrict_teacher_role();
        upgrade_plugin_savepoint(true, 2026113000, 'local', 'informatics_callbacks');
    }
    return true;
}
