<?php

use CFPropertyList\CFPropertyList;

class Tcc_model extends \Model
{
    public function __construct($serial = '')
    {
        parent::__construct('id', 'tcc'); // Primary key, tablename
        $this->rs['id'] = '';
        $this->rs['serial_number'] = $serial;
        $this->rs['dbpath'] = null;
        $this->rs['service'] = null;
        $this->rs['client'] = null;
        $this->rs['client_type'] = null;
        $this->rs['auth_value'] = null;
        $this->rs['allowed'] = null;
        $this->rs['prompt_count'] = null;
        $this->rs['auth_reason'] = null;
        $this->rs['indirect_object_identifier'] = null;
        $this->rs['last_modified'] = null;
    }


    // ------------------------------------------------------------------------
    /**
     * Process data sent by postflight
     *
     * @param string data
     *
     **/
    public function process($data)
    {
        // If data is empty, echo out error
        if (! $data) {
            echo ("Error Processing tcc module: No data found");
        } else {
            
            // Delete previous entries
            $this->deleteWhere('serial_number=?', $this->serial_number);

            // Process incoming tcc.plist
            $parser = new CFPropertyList();
            $parser->parse($data, CFPropertyList::FORMAT_XML);
            $plist = $parser->toArray();
            
            foreach ($plist as $entry){
                // Skip malformed entries before any field assignment / save
                if (empty($entry['client'])) {
                    continue;
                }

                foreach (array('dbpath', 'service', 'client', 'client_type', 'auth_value', 'allowed', 'prompt_count', 'auth_reason', 'indirect_object_identifier', 'last_modified') as $item) {
                    // Missing / empty → null; keep 0 (auth_value / allowed etc.)
                    if (! array_key_exists($item, $entry) || $entry[$item] === '' || $entry[$item] === null) {
                        $this->$item = null;
                    } else {
                        $this->$item = $entry[$item];
                    }
                }

                // Save the data, taste the data
                $this->id = '';
                $this->save();
            }
        }
    }
}