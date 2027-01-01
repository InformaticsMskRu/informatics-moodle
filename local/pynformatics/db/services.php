<?php

$functions = array(
	'local_pynformatics_has_capability' => array(
		'classname'   => 'local_pynformatics_external',
		'methodname'  => 'has_capability',
		'classpath'   => 'local/pynformatics/externallib.php',
		'description' => 'Check capability for pynformatics',
		'type'        => 'read',
	),
	'local_pynformatics_get_own_user' => array(
		'classname'   => 'local_pynformatics_external',
		'methodname'  => 'get_own_user',
		'classpath'   => 'local/pynformatics/externallib.php',
		'description' => 'The token owner and their role shortnames, used by rmatics-back at login',
		'type'        => 'read',
		// rmatics-back calls it with the token that login/token.php issues for this service.
		'services'    => array(MOODLE_OFFICIAL_MOBILE_SERVICE),
	),
	'local_pynformatics_get_user' => array(
		'classname'   => 'local_pynformatics_external',
		'methodname'  => 'get_user',
		'classpath'   => 'local/pynformatics/externallib.php',
		'description' => 'A user and their role shortnames, used by rmatics-back at session refresh',
		'type'        => 'read',
		'capabilities' => 'local/pynformatics:view_user_roles',
	)
);

$services = array(
	'pynformatics' => array(
		'functions' => array ('local_pynformatics_has_capability'),
		'enabled'=>1,
		'restrictedusers' => 1,
	),
	'rmatics_back' => array(
		'functions' => array ('local_pynformatics_get_user', 'core_auth_request_password_reset'),
		'enabled' => 1,
		'restrictedusers' => 1,
		'shortname' => 'rmatics_back',
	)
)

?>
