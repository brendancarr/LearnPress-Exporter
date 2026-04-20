<?php
require_once 'wp-load.php';

function export_course_to_clean_html($course_id, $type = 'lesson') {
    $course = learn_press_get_course($course_id);
    if (!$course) die("Course not found.");

    $output = "<html><head><meta charset='UTF-8'><style>
        body { font-family: Arial, sans-serif; line-height: 1.6; max-width: 800px; margin: 40px auto; }
        .item-break { page-break-after: always; border-bottom: 2px solid #ccc; padding-bottom: 20px; margin-bottom: 50px; }
        h1 { color: #1B75BB; border-bottom: 3px solid #1B75BB; }
        h2 { color: #333; background: #f4f4f4; padding: 10px; }
        .question-box { margin-bottom: 20px; padding: 15px; border-left: 5px solid #1B75BB; background: #fafafa; }
        .options { list-style-type: circle; margin-left: 20px; }
    </style></head><body>";

    $title_prefix = ($type === 'quiz') ? "QUIZ EXPORT: " : "COURSE EXPORT: ";
    $output .= "<h1>" . $title_prefix . esc_html($course->get_title()) . "</h1>";

    $curriculum = $course->get_curriculum();

    if ($curriculum) {
        foreach ($curriculum as $section) {
            $output .= "<h2>SECTION: " . esc_html($section->get_title()) . "</h2>";

            foreach ($section->get_items() as $item) {
                // --- OPTION A: EXPORT LESSONS ---
                if ($type !== 'quiz' && $item->get_item_type() === 'lp_lesson') {
                    $lesson = get_post($item->get_id());
                    $output .= "<div class='item-break'>";
                    $output .= "<h3>LESSON: " . esc_html($lesson->post_title) . "</h3>";
                    $content = apply_filters('the_content', $lesson->post_content);
                    $output .= strip_tags($content, '<h1><h2><h3><h4><p><br><ul><li><ol><b><strong><i><em>');
                    $output .= "</div>";
                }

                // --- OPTION B: EXPORT QUIZZES ---
                if ($type === 'quiz' && $item->get_item_type() === 'lp_quiz') {
                    $quiz_id = $item->get_id();

                    
                    $quiz = $item->get_quiz($quiz_id);
                    //print_r($quiz);
                    $output .= "<div class='item-break'>";
                    $output .= "<h3>QUIZ: " . esc_html(get_the_title($quiz_id)) . "</h3>";

                    $questions = $quiz->get_questions($quiz_id);

                    if ($questions) {
                        $count = 1;
                        foreach ($questions as $question_id) {
                            $question = learn_press_get_question($question_id);

                            $output .= "<div class='question-box'>";
                            $output .= "<strong>Q" . $count . ": " . esc_html($question->get_title()) . "</strong>";
                            
                            $output .= "</div>";
                            $count++;
                        }
                    } else {
                        $output .= "<p>No questions found for this quiz.</p>";
                    }
                    $output .= "</div>";
                }
            }
        }
    }

    $output .= "</body></html>";

    header('Content-Type: text/html; charset=utf-8');
    $filename = ($type === 'quiz' ? "quizzes_" : "lessons_") . $course_id . ".html";
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $output;
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'export_html' && isset($_GET['course_id'])) {
    if (current_user_can('manage_options')) {
        $export_type = isset($_GET['export_type']) ? $_GET['export_type'] : 'lesson';
        export_course_to_clean_html(intval($_GET['course_id']), $export_type);
    }
}