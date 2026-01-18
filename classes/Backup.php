<?php
if (!class_exists('DBConnection')) {
    require_once('../config.php');
    require_once('DBConnection.php');
}

class Backup extends DBConnection {
    public function __construct() {
        parent::__construct();
    }

    public function generate_backup($save_locally = false) {
        $host = DB_SERVER;
        if (strpos($host, ':') !== false) {
            list($host, $port) = explode(':', $host);
        } else {
            $port = 3306;
        }
        $user = DB_USERNAME;
        $pass = DB_PASSWORD;
        $name = DB_NAME;

        $conn = new mysqli($host, $user, $pass, $name, $port);
        if ($conn->connect_error) {
            return array("status" => "error", "message" => "Connection failed: " . $conn->connect_error);
        }

        $conn->select_db($name);
        $conn->query("SET NAMES 'utf8'");

        $tables = array();
        $result = $conn->query('SHOW TABLES');
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }

        $return = "-- Billar System Backup\n";
        $return .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            $result = $conn->query('SELECT * FROM ' . $table);
            $num_fields = $result->field_count;

            $return .= 'DROP TABLE IF EXISTS ' . $table . ';';
            $row2 = $conn->query('SHOW CREATE TABLE ' . $table);
            $row2 = $row2->fetch_row();
            $return .= "\n\n" . $row2[1] . ";\n\n";

            while ($row = $result->fetch_row()) {
                $return .= 'INSERT INTO ' . $table . ' VALUES(';
                for ($j = 0; $j < $num_fields; $j++) {
                    if (isset($row[$j])) {
                        $row[$j] = $conn->real_escape_string($row[$j]);
                        $return .= '"' . $row[$j] . '"';
                    } else {
                        $return .= 'NULL';
                    }
                    if ($j < ($num_fields - 1)) {
                        $return .= ',';
                    }
                }
                $return .= ");\n";
            }
            $return .= "\n\n\n";
        }

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $path = base_app . 'backups/' . $filename;

        if ($save_locally) {
            if (!is_dir(base_app . 'backups')) {
                mkdir(base_app . 'backups');
            }
            file_put_contents($path, $return);
            
            // Update last backup date in system_info
            $now = date('Y-m-d H:i:s');
            $this->conn->query("UPDATE system_info SET meta_value = '{$now}' WHERE meta_field = 'last_backup_date'");
            if($this->conn->affected_rows == 0){
                $this->conn->query("INSERT INTO system_info (meta_field, meta_value) VALUES ('last_backup_date', '{$now}')");
            }

            return array("status" => "success", "message" => "Backup created successfully.", "filename" => $filename);
        } else {
            return array("status" => "success", "content" => $return, "filename" => $filename);
        }
    }

    public function list_backups() {
        $backups = array();
        $dir = base_app . 'backups/';
        if (is_dir($dir)) {
            $files = scandir($dir, SCANDIR_SORT_DESCENDING);
            foreach ($files as $file) {
                if ($file != '.' && $file != '..' && strpos($file, '.sql') !== false) {
                    $backups[] = array(
                        "name" => $file,
                        "date" => date("Y-m-d H:i:s", filemtime($dir . $file)),
                        "size" => round(filesize($dir . $file) / 1024, 2) . " KB"
                    );
                }
            }
        }
        return $backups;
    }

    public function delete_backup($filename) {
        $path = base_app . 'backups/' . $filename;
        if (file_exists($path)) {
            unlink($path);
            return array("status" => "success", "message" => "Backup deleted successfully.");
        }
        return array("status" => "error", "message" => "Backup file not found.");
    }

    public function check_auto_backup() {
        $sql = "SELECT meta_value FROM system_info WHERE meta_field = 'auto_backup_enabled'";
        $res = $this->conn->query($sql)->fetch_assoc();
        $enabled = ($res && $res['meta_value'] == '1');

        if (!$enabled) return;

        $sql = "SELECT meta_value FROM system_info WHERE meta_field = 'backup_frequency'";
        $res = $this->conn->query($sql)->fetch_assoc();
        $frequency = $res ? $res['meta_value'] : 'daily';

        $sql = "SELECT meta_value FROM system_info WHERE meta_field = 'last_backup_date'";
        $res = $this->conn->query($sql)->fetch_assoc();
        $last_backup = $res ? $res['meta_value'] : '1970-01-01 00:00:00';

        $last_ts = strtotime($last_backup);
        $now_ts = time();
        $diff = $now_ts - $last_ts;

        $should_backup = false;
        switch ($frequency) {
            case 'daily':
                if ($diff >= 86400) $should_backup = true;
                break;
            case 'weekly':
                if ($diff >= 604800) $should_backup = true;
                break;
            case 'monthly':
                if ($diff >= 2592000) $should_backup = true;
                break;
        }

        if ($should_backup) {
            $this->generate_backup(true);
        }
    }
}
