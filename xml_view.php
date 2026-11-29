<?php
// ------------------------------------------------------------
// xml_view.php - separate XML page: reads students.xml and displays it
// ------------------------------------------------------------
require 'config.php';
require_login();

// create the XML file from the database if it does not exist yet
// (on Vercel the temporary file can disappear, so it is always rebuilt there)
if (!file_exists(XML_FILE) || getenv('VERCEL')) {
    export_xml($conn);
}

// load the XML document using SimpleXML
$xml = simplexml_load_file(XML_FILE);

$page_title = "XML Records";
require 'header.php';
?>
        <h2>Student Records from XML Document</h2>
        <p class="note">
            These records are read from <b>students.xml</b>, which is updated automatically
            whenever a student is added, edited or deleted.
            <a href="students.xml" target="_blank">Open raw students.xml &rarr;</a>
        </p>

        <table>
            <tr>
                <th>Register No</th><th>Name</th><th>Course</th>
                <th>Semester</th><th>Email</th><th>Contact</th>
            </tr>
            <?php foreach ($xml->student as $st): ?>
            <tr>
                <td><?php echo e($st->register_no); ?></td>
                <td><?php echo e($st->name); ?></td>
                <td><?php echo e($st->course); ?></td>
                <td><?php echo e($st->semester); ?></td>
                <td><?php echo e($st->email); ?></td>
                <td><?php echo e($st->contact); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p class="note">Total records in XML: <b><?php echo count($xml->student); ?></b></p>

        <h3>XML Source</h3>
        <pre class="xml-source"><?php echo e(file_get_contents(XML_FILE)); ?></pre>
<?php require 'footer.php'; ?>
