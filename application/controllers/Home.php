<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller {
    public function index()
    {
        $data = array(
            'judul' => 'Peta UMKM Pondok Betung',
            'content' => 'peta_leaflet'
        );
        $this -> load -> view('layout/viewunion', $data, FALSE);
    }

    // Data titik untuk peta: GeoJSON digabung dengan isian assets/detail_umkm.csv
    public function data()
    {
        $this -> load -> helper('umkm');
        $this -> output
            -> set_content_type('application/json')
            -> set_header('Cache-Control: no-cache')
            -> set_output(json_encode(data_umkm()));
    }
}
/* End of file Home.php */
