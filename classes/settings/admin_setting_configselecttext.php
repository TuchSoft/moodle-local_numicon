<?php

namespace local_numicon\settings;

use admin_setting_configtext;

class admin_setting_configselecttext extends \admin_setting_configtext
{

    private $select;
    public function __construct($name, $visiblename, $description_sel, $description_text, $defaultsetting, $choices)
    {
        parent::__construct($name, '', $description_text, $defaultsetting);
        $choices = [
            '' => get_string('settings:regex:select', 'local_numicon'),
            ' ' => get_string('settings:regex:custom', 'local_numicon'),
            ...$choices,
        ];
        $this->select = new \admin_setting_configselect($name.'_preset', $visiblename, $description_sel, '', $choices);
        $this->select->nosave = true;
    }

    // Set this to true to indicate a custom control is used.
    public function has_custom_form_control(): bool
    {
        return true;
    }


    public function get_setting() {
        return $this->config_read($this->name) ?? $this->defaultsetting;
    }

    /**
     * Renders the custom form control.
     * This is where you would build the combined select/text field HTML.
     */
    public function output_html($data, $query = '')
    {
        $jSelect = "document.getElementById(\"{$this->select->get_id()}\")";
        $jtext = "document.getElementById(\"{$this->get_id()}\")";
        $escaped = str_replace('\\', '\\\\', $data);
        $regexr_text = "Your%20section%2Factivity%20name%20here%0A%0A%0ABelow%20your%20will%20see%20the%20results%3A%0A%3E%20Group1%3A%20Is%20your%20icon%0A%3E%20Group2%3A%20Is%20your%20title%0A%0A%2AClean%20all%20this%20text%20before%20your%20test";
        $regexr_link = "https://regexr.com/?engine=javascript&tool=details&text=$regexr_text&expression=". urlencode($data);


        $settinghtml = $this->select->output_html('', $query);
        $settinghtml .= parent::output_html($data, $query);
        $settinghtml .= "
        <div class='form-item row' style='margin-bottom: 1rem;'>
            <div class='form-label col-sm-3'></div>
            <div class='setting col-sm-9'>
                <button class='btn btn-secondary btn-sm' type='button' onclick='{$jtext}.value = \"{$escaped}\"'>Reset</button>
                <a class='btn btn-secondary btn-sm' href='$regexr_link' target='_blank'>Test your regex</a>
            </div>
        </div>
        
        <script>
            {$jSelect}.addEventListener('input', function() {
                if (this.value) {$jtext}.value = this.value.trim();
            });
        </script>
        <style>
        #admin-regex_preset .form-shortname {
            display: none !important;
        }
        </style>
        ";
        return $settinghtml;
    }


    public function validate_setting(string $data): string
    {
        return '';
    }


}