<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'plmc_settings' );
delete_option( 'fcm_sw_ver' );
global $wpdb;
// Caché de «Colores en el listado».
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\\_transient\\_fcm\\_sw\\_%' OR option_name LIKE '\\_transient\\_timeout\\_fcm\\_sw\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
