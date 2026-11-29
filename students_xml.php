<?php
// ------------------------------------------------------------
// students_xml.php - serves the raw students.xml file.
// On XAMPP the real students.xml file is opened directly; on Vercel
// the address /students.xml is sent here, because files can only be
// written to temporary storage there.
// ------------------------------------------------------------
require 'config.php';
require_login();

export_xml($conn);
header('Content-Type: application/xml; charset=UTF-8');
readfile(XML_FILE);
?>
