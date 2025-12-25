<?php

/**
 * Menampilkan value dari variabel POST atau GET
 * @param string $key nama field atau variabel
 * @param string $default data asli jika null
 * @return string Isi variabel POST atau get
 */
if (!function_exists('set_value')) {
    function set_value($key = null, $default = null)
    {
        global $_POST;
        if (isset($_POST[$key]))
            return $_POST[$key];

        if (!is_null(get($key)))
            return get($key);

        return $default;
    }
}

if (!function_exists('esc_field')) {
    function esc_field($str)
    {
        return $str;
    }
}

if (!function_exists('get_option')) {
    function get_option($option_name)
    {
        global $db;
        return $db->get_var("SELECT option_value FROM tb_options WHERE option_name='$option_name'");
    }
}

if (!function_exists('update_option')) {
    function update_option($option_name, $option_value)
    {
        global $db;
        return $db->query("UPDATE tb_options SET option_value='$option_value' WHERE option_name='$option_name'");
    }
}

if (!function_exists('redirect_js')) {
    function redirect_js($url)
    {
        echo '<script type="text/javascript">window.location.replace("' . $url . '");</script>';
    }
}

if (!function_exists('alert')) {
    function alert($url)
    {
        echo '<script type="text/javascript">alert("' . $url . '");</script>';
    }
}

if (!function_exists('print_msg')) {
    function print_msg($msg, $type = 'danger')
    {
        echo ('<div class="alert alert-' . $type . ' alert-dismissible" role="alert">
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' . $msg . '</div>');
    }
}

if (!function_exists('get_client_ip')) {
    function get_client_ip()
    {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
}

if (!function_exists('ses_id')) {
    function ses_id()
    {
        return session_id();
    }
}

if (!function_exists('get_jk_radio')) {
    function get_jk_radio($selected)
    {
        $a = "";
        $array = array('Laki-laki', 'Perempuan');
        foreach ($array as $arr) {
            if ($arr == $selected)
                $a .= "<label class='radio-inline'>
                      <input type='radio' name='jk' value='$arr' checked> $arr
                    </label>";
            else
                $a .= "<label class='radio-inline'>
                      <input type='radio' name='jk' value='$arr'> $arr
                    </label>";
        }
        return '<div class="radio">' . $a . '</div>';
    }
}

if (!function_exists('print_error')) {
    function print_error($msg)
    {
        die('<!DOCTYPE html>
        <html>
            <head><title>Error</title>
            <link href="../assets/css/united-bootstrap.min.css" rel="stylesheet"/>
            <body>
                <div class="container" style="margin:20px auto; width:400px">
                    <p class="alert alert-warning">' . $msg . ' <a href="javascript:history.back(-1)">Kembali</a></p>                
                </div>
            </body>
        </html>');
    }
}

if (!function_exists('tgl_indo')) {
    function tgl_indo($date)
    {
        $tanggal = explode('-', $date);
        $array_bulan = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        $bulan = $array_bulan[(int)$tanggal[1]];
        return $tanggal[2] . ' ' . $bulan . ' ' . $tanggal[0];
    }
}

if (!function_exists('terbilang')) {
    function terbilang($x)
    {
        $abil = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        if ($x < 12)
            return " " . $abil[$x];
        elseif ($x < 20)
            return terbilang($x - 10) . "belas";
        elseif ($x < 100)
            return terbilang($x / 10) . " puluh" . terbilang($x % 10);
        elseif ($x < 200)
            return " seratus" . terbilang($x - 100);
        elseif ($x < 1000)
            return terbilang($x / 100) . " ratus" . terbilang($x % 100);
        elseif ($x < 2000)
            return " seribu" . terbilang($x - 1000);
        elseif ($x < 1000000)
            return terbilang($x / 1000) . " ribu" . terbilang($x % 1000);
        elseif ($x < 1000000000)
            return terbilang($x / 1000000) . " juta" . terbilang($x % 1000000);
    }
}
