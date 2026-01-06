<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
include_once APPPATH . 'helpers/qrcode/qrlib.php';

/**
 * CodeIgniter QR Code Generator Library
 * 
 * Wrapper dari PHP QR Code by Dominik Dzienia
 * Sumber: http://phpqrcode.sourceforge.net/
 */

class Ciqrcode
{
    public function __construct()
    {
        // Load helper yang diperlukan
        include_once APPPATH . 'helpers/qrcode/qrlib.php';
    }

    /**
     * Fungsi generate QR code
     *
     * @param array $params - 
     *   'data'   => data string,
     *   'level'  => ECC level (L, M, Q, H),
     *   'size'   => ukuran pixel,
     *   'savename' => path simpan file (jika ingin disimpan)
     */
    public function generate($params = [])
    {
        if (!isset($params['data'])) {
            return false;
        }

        $data = $params['data'];
        $level = isset($params['level']) ? $params['level'] : 'L';
        $size = isset($params['size']) ? $params['size'] : 10;
        $margin = isset($params['margin']) ? $params['margin'] : 1;

        if (isset($params['savename'])) {
            QRcode::png($data, $params['savename'], $level, $size, $margin);
            return $params['savename'];
        } else {
            QRcode::png($data, null, $level, $size, $margin);
        }
    }
}

/* End of file ciqrcode.php */
/* Location: ./application/libraries/ciqrcode.php */
