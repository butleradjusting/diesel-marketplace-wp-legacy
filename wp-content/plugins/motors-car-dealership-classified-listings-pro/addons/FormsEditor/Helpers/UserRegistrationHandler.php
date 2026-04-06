<?php

namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers;

class UserRegistrationHandler {

	public static function save_fields_to_user_meta( int $user_id ): void {
		if ( class_exists( FormFieldsHandler::class ) ) {
			FormFieldsHandler::save_form_fields_to_user_meta(
				$user_id,
				'sign_up',
				array(
					'skip_fields' => array(
						'stm_nickname',
						'stm_user_first_name',
						'stm_user_last_name',
						'stm_user_phone',
						'stm_user_mail',
						'stm_user_password',
					),
				)
			);
		}
	}
}
