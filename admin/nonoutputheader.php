<?php
// part of orsee. see orsee.org
$debug__script_started=microtime();
include("../config/settings.php");
include("../config/system.php");
include("../config/requires.php");

$proceed=true;
if ($proceed) {
    $document=thisdoc();
    if ($settings__stop_admin_site=="y" && $document!="error_temporarily_disabled.php") {
        redirect("admin/error_temporarily_disabled.php");
    }
}

if ($proceed) {
    site__database_config();
    $settings=load_settings();
    $settings['style']=$settings['orsee_admin_style'];
    $color=load_colors();
    orsee_session_register_handler();
    session_start();
    if (isset($_SESSION['expadmindata'])) {
        $expadmindata=$_SESSION['expadmindata'];
    } else {
        $expadmindata=array();
    }

    // Check for login
    if ((!(isset($expadmindata['adminname']) && $expadmindata['adminname'])) && $document!="admin_login.php") {
        redirect("admin/admin_login.php");
        $proceed=false;
    }
}

if ($proceed) {
    // same as admin/header.php: a requested password change comes first (also for downloads/exports)
    if (isset($expadmindata['pw_update_requested']) && $expadmindata['pw_update_requested'] && $document!="admin_logout.php") {
        redirect("admin/admin_pw.php");
    }
}

if ($proceed) {
    if (isset($_REQUEST['new_language'])) {
        $k=array_search($_REQUEST['new_language'],get_languages(),true);
        if ($k!==false) {
            $all_languages=get_languages();
            $expadmindata['language']=$all_languages[$k];
            $_SESSION['expadmindata']=$expadmindata;
        }
    }

    // the language code is used as a column name in SQL: only accept installed languages
    if (!isset($expadmindata['language']) || !in_array($expadmindata['language'],get_languages(),true)) {
        $expadmindata['language']=$settings['admin_standard_language'];
        $_SESSION['expadmindata']=$expadmindata;
    }

    $authdata['language']=$expadmindata['language'];
    $_SESSION['authdata']=$authdata;

    $lang=load_language($expadmindata['language']);

    if (!isset($title)) {
        $title="";
    }
    $pagetitle=$settings['default_area'].': '.$title;
}
?>
