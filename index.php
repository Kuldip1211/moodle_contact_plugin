<?php

require_once('../../config.php');

$PAGE->set_context(context_system::instance());
$PAGE->set_url(new moodle_url('/local/contactform/index.php'));
$PAGE->set_pagelayout('standard');
$PAGE->set_title(get_string('pluginname', 'local_contactform'));
$PAGE->set_heading(get_string('pluginname', 'local_contactform'));

echo $OUTPUT->header();
echo html_writer::start_div('container mt-5');
echo html_writer::tag('h1', get_string('pluginname', 'local_contactform'));
echo html_writer::end_div();
echo $OUTPUT->footer();