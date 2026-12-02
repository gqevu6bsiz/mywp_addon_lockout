<?php

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

if( ! class_exists( 'MywpControllerAbstractModule' ) ) {
  return false;
}

if ( ! class_exists( 'MywpControllerModuleLockoutSiteRestapi' ) ) :

final class MywpControllerModuleLockoutSiteRestapi extends MywpControllerAbstractModule {

  static protected $id = 'lockout_frontend_archive';

  static protected $is_do_controller = true;

  protected static function after_init() {

    add_filter( 'mywp_controller_pre_get_model_' . self::$id , array( __CLASS__ , 'mywp_controller_pre_get_model' ) );

  }

  public static function mywp_controller_pre_get_model( $pre_model ) {

    $pre_model = true;

    return $pre_model;

  }

  public static function mywp_wp_loaded() {

    if( is_admin() ) {

      return false;

    }

    if( ! self::is_do_controller() ) {

      return false;

    }

    add_action( 'mywp_controller_after_do_site_rest_api_rest_request_before_callbacks' , array( __CLASS__ , 'mywp_controller_after_do_site_rest_api_rest_request_before_callbacks' ) );

  }

  private static function do_lockout( $args ) {

    MywpControllerModuleLockout::set_lockout_remote_data( $args );

    MywpControllerModuleLockout::lockout();

  }

  public static function mywp_controller_after_do_site_rest_api_rest_request_before_callbacks() {

    if( ! self::is_do_function( __FUNCTION__ ) ) {

      return false;

    }

    $args = array(
      'reason' => 'Disable Users Rest API',
    );

    self::do_lockout( $args );

  }

}

MywpControllerModuleLockoutSiteRestapi::init();

endif;
