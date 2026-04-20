# LearnPress Course Content Exporter

This script allows you to export LearnPress lessons or quizzes into a clean, printable HTML format. It bypasses complex page builder layouts and exports the rendered lesson page, to give you the raw educational content.

## Installation
1. Upload the `export.php` file directly into the **root folder** of your WordPress installation (the same folder where `wp-config.php` and `wp-load.php` are located).

## Usage
To trigger an export, navigate to the following URLs in your browser while logged in as an **Administrator**. Replace `###` with the actual ID of the course you wish to export. You can find this ID when you go to edit the course, it will say post=### in your address bar.

### Export Quizzes
This will output the quiz titles and all associated questions/options, skipping the lesson content.
> `yourdomain.com/export.php?action=export_html&course_id=###&export_type=quiz`

### Export Lessons
This will output the curriculum text and formatting for all lessons, skipping the quizzes.
> `yourdomain.com/export.php?action=export_html&course_id=###&export_type=lesson`

---

## Requirements
* **LearnPress Plugin:** Must be active.
* **Permissions:** You must be logged in and have `manage_options` capabilities (Administrator) to run the script.
* **Cleanup:** For security reasons, it is recommended that you delete this script from your server once you have finished your exports.