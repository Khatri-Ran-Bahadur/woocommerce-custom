<?php
namespace Inc\Base;

class Enqueue extends BaseController
{
    public function register() {
        // add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
        // add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
    }

    public function enqueue() {
        // Enqueue all our scripts
        // wp_enqueue_style( 'mypluginstyle', $this->plugin_url . 'assets/myscript.css' );
        // wp_enqueue_script( 'mypluginscript', $this->plugin_url . 'assets/myscript.js' );
    }
}
