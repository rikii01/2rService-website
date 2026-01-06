<?php
require_once(APPPATH.'libraries/phpqrcode/qrlib.php');

class Qrcode {
  public function generate($data, $filename, $quality = 'H', $size = 4, $margin = 2)
  {
    $path = FCPATH . 'assets/qr/';
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $filepath = $path . $filename;
    QRcode::png($data, $filepath, $quality, $size, $margin);

    return 'assets/qr/' . $filename;
  }
}
