<?php
/**
 * tcc module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Tcc_controller extends Module_controller
{
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
    * Default method
    *
    * @author AvB
    **/
    public function index()
    {
        echo "You've loaded the tcc module!";
    }

     /**
     * Get TCC service data for scroll widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_scroll_widget($service)
    {
        // Sanitize input - fix regex pattern and validate
        $service = preg_replace("/[^A-Za-z0-9_\-]+/", '', $service);
        
        if (empty($service)) {
            jsonView([]);
            return;
        }
        
        // Use parameterized query to prevent SQL injection; only granted access
        $sql = "SELECT COUNT(CASE WHEN `service` <> '' AND `service` IS NOT NULL THEN 1 END) AS count, service, client 
                FROM tcc
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND `service` = ?
                AND `allowed` = ?
                GROUP BY client
                ORDER BY count DESC";

        $out = [];
        $queryobj = new Tcc_model;
        foreach ($queryobj->query($sql, [$service, 1]) as $obj) {
            if ("$obj->count" !== "0") {
                $obj->service = $obj->service ? $obj->service : 'Unknown';
                $out[] = $obj;
            }
        }

        jsonView($out);
    }

    /**
    * Retrieve data in json format
    *
    * @return void
    * @author tuxudo
    **/
    public function get_tab_data($serial_number = '')
    {
        // Sanitize input - fix regex pattern and validate
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        if (empty($serial_number)) {
            $obj = new View();
            $obj->view('json', array('msg' => []));
            return;
        }

        // Use secure select method with parameterized query
        $queryobj = new Tcc_model();
        $tcc_tab = $queryobj->select(
            'service, client, auth_value, allowed, prompt_count, auth_reason, indirect_object_identifier, last_modified, dbpath',
            'serial_number = ?',
            [$serial_number]
        );
        
        $obj = new View();
        $obj->view('json', array('msg' => current(array('msg' => $tcc_tab)))); 
    }
} // END class Tcc_controller
