<?php

$local_pynformatics_capabilities = array(
	'local/pynformatics:check_capability' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	// Read any user's roles. No archetype: only for the rmatics-back service account.
	'local/pynformatics:view_user_roles' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'local/pynformatics:problem_edit' => array(
		'captype' => 'write',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'local/pynformatics:contest_reload' => array(
		'captype' => 'write',
		'contextlevel' => CONTEXT_SYSTEM,
	),

	'local/pynformatics:problem_teacher_view' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,

	),
	'local/pynformatics:show_hidden_submits' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'local/pynformatics:problem_admin' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'local/pynformatics:problem_view_analysis' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'moodle/ejudge_submits:comment' => array(
		'captype' => 'read',
		'contextlevel' => CONTEXT_SYSTEM,
		'archetypes' => array(
			'manager' => CAP_ALLOW,
		),
	),
	// Moderation of rubricator tags in py-source. No archetype: site admins, or roles it is assigned to by hand.
	'moodle/source_tree:edit' => array(
		'captype' => 'write',
		'contextlevel' => CONTEXT_SYSTEM,
	),
	'moodle/source_tree:manage_contest' => array(
		'captype' => 'write',
		'contextlevel' => CONTEXT_SYSTEM,
	),
);

?>
