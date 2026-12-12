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
}

?>

