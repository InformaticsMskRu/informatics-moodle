<?php

require_once($CFG->libdir . "/externallib.php");

class local_pynformatics_external extends external_api {
	public static function has_capability_parameters() {
		return new external_function_parameters(
			array(
				'moodlesid' => new external_value(PARAM_TEXT, 'MoodleSid from cookies', VALUE_DEFAULT, ''),
				'capability' => new external_value(PARAM_TEXT, 'String capability', VALUE_DEFAULT, ''),
				'courseid' => new external_value(PARAM_INT, 'int course id', VALUE_DEFAULT, 0),
				'localrole' => new external_value(PARAM_BOOL, 'ignore roles assigned site-wide', VALUE_DEFAULT, false)
			)
		);
	}

	// has_capability() also counts roles assigned site-wide, this one does not.
	private static function has_local_role_with_capability($capability, context $context, $userid) {
		$allowed = get_roles_with_capability($capability, CAP_ALLOW, $context);
		$systemcontextid = context_system::instance()->id;
		foreach (get_user_roles($context, $userid) as $assignment) {
			if ($assignment->contextid != $systemcontextid && isset($allowed[$assignment->roleid])) {
				return true;
			}
		}
		return false;
	}

	public static function has_capability($moodlesid = '', $capability = '', $courseid = 0, $localrole = false) {
		global $USER;
		
		$params = self::validate_parameters(self::has_capability_parameters(),
			array(
				'moodlesid' => $moodlesid,
				'capability' => $capability,
                                'courseid' => $courseid,
				'localrole' => $localrole,
			)
		);

		$context = context_system::instance();
		self::validate_context($context);

		$session_info = \core\session\manager::time_remaining($params['moodlesid']);
		$userid = $session_info['userid'];
		if (!has_capability('local/pynformatics:check_capability', $context)) {
                        if ($courseid > 0) { 
                             $context = context_course::instance($courseid);
                        }
			$flag = $params['capability'] && has_capability($params['capability'], $context, $userid);
			if ($flag && $params['localrole']) {
				$flag = self::has_local_role_with_capability($params['capability'], $context, $userid);
			}
			return array('user_id' => $userid, 'capability'=> array('name'=>$params['capability'],'status'=>$flag));
		} else {
			return $userid."_".' fail';
		}
	}

	public static function has_capability_returns() {
		return new external_single_structure(array(
			'user_id'=> new external_value(PARAM_INT, 'user id'),
			'capability' => new external_single_structure(array(
				'name' => new external_value(PARAM_TEXT, 'capability name'),
				'status' =>  new external_value(PARAM_BOOL, 'value')
			))
		));
	}

	public static function get_own_user_parameters() {
		return new external_function_parameters(array());
	}

	// Who the token belongs to, with the shortnames of the roles assigned to them in any context.
	public static function get_own_user() {
		global $USER, $DB;

		self::validate_context(context_system::instance());

		return self::user_with_roles($USER);
	}

	public static function get_own_user_returns() {
		return self::user_with_roles_returns();
	}

	public static function get_user_parameters() {
		return new external_function_parameters(array(
			'userid' => new external_value(PARAM_INT, 'user id')
		));
	}

	// The same for any user, for a service token: rmatics-back has no user token when it refreshes a session.
	public static function get_user($userid) {
		global $DB;

		$params = self::validate_parameters(self::get_user_parameters(), array('userid' => $userid));

		$context = context_system::instance();
		self::validate_context($context);
		require_capability('local/pynformatics:view_user_roles', $context);

		$user = $DB->get_record('user', array('id' => $params['userid'], 'deleted' => 0, 'suspended' => 0));
		if (!$user) {
			throw new moodle_exception('invaliduser');
		}

		return self::user_with_roles($user);
	}

	public static function get_user_returns() {
		return self::user_with_roles_returns();
	}

	private static function user_with_roles($user) {
		global $DB;

		$roles = $DB->get_fieldset_sql(
			'SELECT DISTINCT r.shortname
			   FROM {role} r
			   JOIN {role_assignments} ra ON ra.roleid = r.id
			  WHERE ra.userid = ?',
			array($user->id)
		);

		return array(
			'id' => $user->id,
			'username' => $user->username,
			'firstname' => $user->firstname,
			'lastname' => $user->lastname,
			'email' => $user->email,
			'roles' => $roles,
		);
	}

	private static function user_with_roles_returns() {
		return new external_single_structure(array(
			'id' => new external_value(PARAM_INT, 'user id'),
			'username' => new external_value(PARAM_RAW, 'username'),
			'firstname' => new external_value(PARAM_RAW, 'first name'),
			'lastname' => new external_value(PARAM_RAW, 'last name'),
			'email' => new external_value(PARAM_RAW, 'email'),
			'roles' => new external_multiple_structure(new external_value(PARAM_RAW, 'role shortname'))
		));
	}
}

?>

