<?php

defined('MOODLE_INTERNAL') || die();

function xmldb_local_pynformatics_upgrade($oldversion) {
    if ($oldversion < 2026113000) {
        // Archetypes in access.php are not applied to a capability that is already installed.
        foreach (get_archetype_roles('manager') as $role) {
            assign_capability('moodle/ejudge_submits:comment', CAP_ALLOW, $role->id,
                context_system::instance()->id, true);
        }
        upgrade_plugin_savepoint(true, 2026113000, 'local', 'pynformatics');
    }

    return true;
}
