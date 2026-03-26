<?php
defined('MOODLE_INTERNAL') || die();

// Plugin hooks/functions can be added here if needed

function local_contactform_extend_nvaigation_user($profilenode,$user,$usercontext){
    global $USER;

    if($user->id == $USER->id){
      return;
    }

    $url = new moodle_url('/local/contactform/index.php',array('userid'=>$user->id));

    $profilenode->add(get_string('pluginame', 'local_contactform'),$url,navigation_node::TYPE_SETTING,null,'local_contactform');

}