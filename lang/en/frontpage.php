<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Course activity interface.
 *
 * @package mod_frontpage
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design source-available software license; see LICENSE.md
 */

$string['pluginname'] = 'Frontpage Course Activity';
$string['modulename'] = 'Frontpage Course Activity';
$string['modulenameplural'] = 'Frontpage course activities';
$string['pluginadministration'] = 'Frontpage administration';
$string['frontpagename'] = 'Activity name';
$string['editcontent'] = 'Edit content';
$string['completionallactivities'] = 'Require all activities and resources included on this Frontpage to be completed';
$string['completiondetail:allactivities'] = 'Complete all included activities and resources that use activity completion';
$string['frontpage:addinstance'] = 'Add a Frontpage activity';
$string['frontpage:view'] = 'View a Frontpage activity';
$string['frontpage:managecontent'] = 'Manage Frontpage activity content';
$string['frontpage:publishcontent'] = 'Publish activity content';
$string['privacy:metadata'] = 'Page content and author attribution belong to local_frontpage. Moodle manages course access, completion and activity introductions.';
$string['notpublished'] = 'This page has not been published yet.';
$string['missingreference'] = 'Select an activity available in this course.';
$string['completionallactivities_help'] = 'The optional all referenced activities rule uses enabled references in the current publication. References in a disabled grid are excluded. Activities without completion tracking are skipped. At least one tracked activity is required. Missing or deleted references keep the rule incomplete. Hidden or temporarily unavailable tracked activities still use their native completion state. Completion with pass or fail counts as completed. Historical previews do not award completion.';
$string['frontpage:editcss'] = 'Edit CSS for this Frontpage activity';
$string['unsupportedupgrade'] = 'This package cannot update the installed version. Restore the previous plugin files.';
$string['updateinfo_heading'] = 'Package information: {$a}';
$string['updateinfo_verified'] = 'The embedded publisher record matches the installed release line.';
$string['updateinfo_missing'] = 'This package has no embedded publisher verification record.';
$string['updateinfo_line'] = 'This package identifies a different release line from the installed plugin.';
$string['updateinfo_mismatch'] = 'The embedded publisher record could not be verified against the installed plugin\'s publisher information.';
$string['updateinfo_unavailable'] = 'Publisher information for the selected package could not be read.';
$string['updateinfo_choice'] = 'Review the package source and Moodle\'s validation details before continuing. Use "{$a}" below to cancel.';
