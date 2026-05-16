<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    #[\AllowDynamicProperties]

        class ProductModel extends CI_Model {

            public function get_total_products() {
                return $this->db->get('products')->result();
            }
        

        
        }
?>