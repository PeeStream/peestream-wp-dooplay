<?php
/**
 * PeeStream AutoPublish Webhook Handler.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'PeeStream_Webhook_Handler' ) ) {
	class PeeStream_Webhook_Handler {
		public static function verify_signature( $payload, $signature, $secret ) {
			if ( empty( $secret ) || empty( $signature ) || ! is_string( $payload ) ) {
				return false;
			}

			$signature = trim( (string) $signature );
			if ( 0 === stripos( $signature, 'sha256=' ) ) {
				$signature = substr( $signature, 7 );
			}

			if ( ! preg_match( '/^[a-f0-9]{64}$/i', $signature ) ) {
				return false;
			}

			$expected = hash_hmac( 'sha256', $payload, $secret );
			return hash_equals( $expected, $signature );
		}

		public static function is_duplicate( $event_id ) {
			$event_id = trim( (string) $event_id );
			if ( empty( $event_id ) ) {
				return false;
			}
			$key = 'peestream_webhook_processed_' . hash( 'sha256', $event_id );
			return (bool) get_transient( $key );
		}

		public static function mark_event_processed( $event_id ) {
			$event_id = trim( (string) $event_id );
			if ( empty( $event_id ) ) {
				return;
			}
			$key = 'peestream_webhook_processed_' . hash( 'sha256', $event_id );
			set_transient( $key, 1, 72 * HOUR_IN_SECONDS );
		}
	}
}
