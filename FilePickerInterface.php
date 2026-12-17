<?php
namespace CMSMS;

// Standalone copy of the CMSMS 2.2 FilePicker contract. No picker is instantiated.
interface FilePickerInterface
{
    public function get_profile_or_default($profile_name, $dir = null, $uid = null);
    public function get_default_profile($dir = null, $uid = null);
    public function get_browser_url();
    public function get_html($name, $value, \CMSMS\FilePickerProfile $profile);
}
