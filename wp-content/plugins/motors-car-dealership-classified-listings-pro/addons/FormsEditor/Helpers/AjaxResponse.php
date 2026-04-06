<?php
namespace MotorsVehiclesListing\Pro\Addons\FormsEditor\Helpers;

trait AjaxResponse {

	protected function send_error( string $message, array $errors = array(), string $status = 'danger' ): void {
		wp_send_json(
			array(
				'success' => false,
				'status'  => $status,
				'message' => $message,
				'errors'  => $errors,
			)
		);
	}

	protected function send_success( string $message, array $data = array(), string $status = 'success' ): void {
		wp_send_json(
			array(
				'success' => true,
				'status'  => $status,
				'message' => $message,
				'data'    => $data,
			)
		);
	}
}
