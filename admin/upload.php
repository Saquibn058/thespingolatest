<?php
include_once('include/function.php');

if(isset($_FILES["file"])) {  
    for($i=0; $i<count($_FILES["file"]["name"]); $i++) {  
        $x = '5';
        $pre = substr(str_shuffle("0123456789abcdefghijklmnopqrstvwxyzABCDEFGHIJKLMNOPQRSTVWXYZ"), 0, $x);
        $allowedImageExts = array("gif", "jpeg", "jpg", "png", "webp");
        $allowedExts = array_merge($allowedImageExts, array("mp4", "pdf", "svg"));
        $temp = explode(".", $_FILES["file"]["name"][$i]);
        $extension = end($temp);
        $filen = basename($_FILES["file"]["name"][$i], '.'.$extension);
        $filen = preg_replace('/[^a-zA-Z0-9]+/', '', $filen);
        $filen = str_replace(' ', '-', $filen);

        // Generate year and month wise folder structure
        $yearMonthPath = date("Y") . "/" . date("m");
        $uploadDir = COREPATH . "/image/upload/" . $yearMonthPath . "/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Check if the file type is allowed and its size
        if (in_array($extension, $allowedExts) && ($_FILES["file"]["size"][$i] < 104857600)) {
            if ($_FILES["file"]["error"][$i] > 0) {
                // Handle file upload error
            } else {
                // Define target path for original file
                $filename = $pre . '-' . $filen . '.' . $extension;
                $sourcePath = $_FILES["file"]["tmp_name"][$i];
                $originalTargetPath = $uploadDir . $filename;

                if (in_array($extension, $allowedImageExts)) {
                    $image = imagecreatefromstring(file_get_contents($sourcePath));
                    $width = imagesx($image);
                    $height = imagesy($image);

                    // Resize original image if necessary
                    if ($width > 1920 || $height > 1920) {
                        $ratio = $width / $height;
                        if ($ratio > 1) {
                            $new_width = 1920;
                            $new_height = 1920 / $ratio;
                        } else {
                            $new_height = 1920;
                            $new_width = 1920 * $ratio;
                        }
                        $image = imagescale($image, $new_width, $new_height);
                    }

                    // Save original image as WebP if not already, with original dimension consideration
                    $originalWebPPath = $uploadDir . $pre . '-' . $filen . '.webp';
                    imagepalettetotruecolor($image);
                    imagewebp($image, $originalWebPPath, 80);
                    imagedestroy($image);

                    // File name for sis_insert_media should include changed extension if applicable
                    $databaseFilename = $pre . '-' . $filen;
                    $extension = 'webp';

                    // Sizes array including 150 pixels
                    $sizes = [150, 300, 600];
                    foreach ($sizes as $size) {
                        $thisWidth = $width > $size ? $size : $width;
                        $thisHeight = $height > $size ? (int)($height * ($size / $width)) : $height;
                        $resizedImage = imagescale($image, $thisWidth, $thisHeight);
                        $newFilename = $pre . '-' . $filen . '-' . $size . 'x' . $size . '.webp';
                        $newPath = $uploadDir . $newFilename;
                        imagepalettetotruecolor($resizedImage);
                        imagewebp($resizedImage, $newPath, 80);
                        imagedestroy($resizedImage);
                        $extension = 'webp';
                    }
                } else {
                    // Move uploaded file for video and PDF
                    move_uploaded_file($sourcePath, $originalTargetPath);
                    $databaseFilename = $filename; // Use original filename for non-image files
                }

                // Insert image or file record into database
                $mediaIns = $obj->sis_insert_media($filen, "image/upload/" . $yearMonthPath . "/" . $databaseFilename, $extension);
                $getMedia = $obj->sis_query("SELECT * FROM `media` WHERE id='" . $mediaIns['ID'] . "'");

                echo '<div class="media-file"><input type="checkbox" class="mediacheck" name="media" id="media'.$getMedia['id'].'" checked="" /><label for="media'.$getMedia['id'].'"><img class="media'.$getMedia['id'].'" src="'.SITEURL.$getMedia['location'].'.'.$getMedia['type'].'" data="'.SITEURL.$getMedia['location'].'.'.$getMedia['type'].'" /><span class="cover-checkbox"><i class="fas fa-check"></i></span></label></div><div class="info">'.$getMedia['title'].'</div>';
            }
        } else {
            echo "Invalid file format or size.";
        }
    }
    exit();  
}