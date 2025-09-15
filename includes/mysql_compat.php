<?php
// Lightweight mysql_* compatibility layer using mysqli for legacy code.
// Only implements functions used by this project.

if (!function_exists('mysql_pconnect')) {
    function mysql_pconnect($host, $user, $pass) {
        $parts = explode(':', $host, 2);
        $hostname = $parts[0];
        $port = isset($parts[1]) ? (int) $parts[1] : ini_get('mysqli.default_port');
        $link = @mysqli_connect($hostname, $user, $pass, '', $port);
        if (!$link) {
            trigger_error(mysqli_connect_error(), E_USER_ERROR);
        }
        $GLOBALS['__mysql_compat_link'] = $link;
        return $link;
    }
}

if (!function_exists('mysql_connect')) {
    function mysql_connect($host, $user, $pass) {
        return mysql_pconnect($host, $user, $pass);
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($db, $link_identifier = null) {
        $link = $link_identifier ?: (isset($GLOBALS['__mysql_compat_link']) ? $GLOBALS['__mysql_compat_link'] : null);
        if (!$link) return false;
        return mysqli_select_db($link, $db);
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link_identifier = null) {
        $link = $link_identifier ?: (isset($GLOBALS['__mysql_compat_link']) ? $GLOBALS['__mysql_compat_link'] : null);
        if (!$link) return false;
        return mysqli_query($link, $query);
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }
}

if (!function_exists('mysql_result')) {
    function mysql_result($result, $row, $field = 0) {
        if (!mysqli_data_seek($result, $row)) return false;
        $d = mysqli_fetch_array($result);
        if ($d === null || $d === false) return false;
        return is_numeric($field) ? (isset($d[$field]) ? $d[$field] : null) : (isset($d[$field]) ? $d[$field] : null);
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($string) {
        $link = isset($GLOBALS['__mysql_compat_link']) ? $GLOBALS['__mysql_compat_link'] : null;
        return $link ? mysqli_real_escape_string($link, $string) : addslashes($string);
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link_identifier = null) {
        $link = $link_identifier ?: (isset($GLOBALS['__mysql_compat_link']) ? $GLOBALS['__mysql_compat_link'] : null);
        return $link ? mysqli_error($link) : '';
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result) {
        if ($result instanceof mysqli_result) {
            mysqli_free_result($result);
        }
        return true;
    }
}

if (!function_exists('mysql_set_charset')) {
    function mysql_set_charset($charset, $link_identifier = null) {
        $link = $link_identifier ?: (isset($GLOBALS['__mysql_compat_link']) ? $GLOBALS['__mysql_compat_link'] : null);
        return $link ? mysqli_set_charset($link, $charset) : false;
    }
}

?>

