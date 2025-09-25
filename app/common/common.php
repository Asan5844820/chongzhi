<?php
function aa($d){
    print_r($a);exit;
}
// 这是系统自动生成的公共文件
//文件上
function getChunkFilename($chunkNumber, $identifier, $filename) {
     $uploads_dir = "uploads/max/".date('Ymd');
    $temp_dir = $uploads_dir . '/' . $identifier;
    return $temp_dir . '/' . $filename . '.part' . $chunkNumber;
}

function cleanIdentifier($identifier) {
    return $identifier;
    //return  preg_replace('/^0-9A-Za-z_-/', '', $identifier);
}

//$maxFileSize = 2*1024*1024*1024;
function yanzheng($chunkNumber, $chunkSize, $totalSize, $identifier, $filename, $fileSize = '') {
    // Clean up the identifier
    //$identifier = cleanIdentifier($identifier);
    // Check if the request is sane
    if ($chunkNumber == 0 || $chunkSize == 0 || $totalSize == 0 || $identifier == 0 || $filename == "") {
        return 'non_resumable_request';
    }
    $numberOfChunks = max(floor($totalSize / ($chunkSize * 1.0)), 1);
    if ($chunkNumber > $numberOfChunks) {
        return 'invalid_resumable_request1';
    }
    // Is the file too big?
//      if($maxFileSize && $totalSize>$maxFileSize) {
//          return 'invalid_resumable_request2';
//      }
    if ($fileSize != "") {
        if ($chunkNumber < $numberOfChunks && $fileSize != $chunkSize) {
            // The chunk in the POST request isn't the correct size
            return 'invalid_resumable_request3';
        }
        if ($numberOfChunks > 1 && $chunkNumber == $numberOfChunks && $fileSize != (($totalSize % $chunkSize) + $chunkSize)) {
            // The chunks in the POST is the last one, and the fil is not the correct size
            return 'invalid_resumable_request4';
        }
        if ($numberOfChunks == 1 && $fileSize != $totalSize) {
            // The file is only a single chunk, and the data size does not fit
            return 'invalid_resumable_request5';
        }
    }
    return 'valid';
}

/**
 *
 * Delete a directory RECURSIVELY
 * @param string $dir - directory path
 * @link http://php.net/manual/en/function.rmdir.php
 */
function rrmdir($dir) {
    if (is_dir($dir)) {
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object != "." && $object != "..") {
                if (filetype($dir . "/" . $object) == "dir") {
                    rrmdir($dir . "/" . $object);
                } else {
                    unlink($dir . "/" . $object);
                }
            }
        }
        reset($objects);
        rmdir($dir);
    }
}

/**
 *
 * Check if all the parts exist, and
 * gather all the parts of the file together
 * @param string $dir - the temporary directory holding all the parts of the file
 * @param string $fileName - the original file name
 * @param string $chunkSize - each chunk size (in bytes)
 * @param string $totalSize - original file size (in bytes)
 */
function createFileFromChunks($temp_dir, $fileName, $chunkSize, $totalSize) {
    // count all the parts of this file
     $uploads_dir = "uploads/max/".date('Ymd');
    $total_files = 0;
    foreach (scandir($temp_dir) as $file) {
        if (stripos($file, $fileName) !== false) {
            $total_files++;
        }
    }
    // check that all the parts are present
    // the size of the last part is between chunkSize and 2*$chunkSize
    if ($total_files * $chunkSize >= ($totalSize - $chunkSize + 1)) {
       $uploads_dir = "uploads/max/".date('Ymd');
        // create the final destination file
        if (($fp = fopen($uploads_dir . '/' . $fileName, 'w')) !== false) {
            for ($i = 1; $i <= $total_files; $i++) {
                fwrite($fp, file_get_contents($temp_dir . '/' . $fileName . '.part' . $i));
                //_log('writing chunk '.$i);
            }
            fclose($fp);
        } else {
            _log('cannot create the destination file');
            return false;
        }
        // rename the temporary directory (to avoid access from other
        // concurrent chunks uploads) and than delete it
        if (rename($temp_dir, $temp_dir . '_UNUSED')) {
            rrmdir($temp_dir . '_UNUSED');
        } else {
            rrmdir($temp_dir);
        }
    }
}

function _log($str) {
    // log to the output
    $log_str = date('d.m.Y') . ": {$str}\r\n";
    echo $log_str;
    // log to file
    if (($fp = fopen('upload_log.txt', 'a+')) !== false) {
        fputs($fp, $log_str);
        fclose($fp);
    }
}
