<?php
/**
 * Plugin Name: Nham LearnPress Addon
 * Description: Plugin tùy chỉnh LearnPress (Thông báo, Shortcode thống kê, Đổi màu nút).
 * Version: 1.0
 * Author: Thùy Nhâm
 */

// Chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* --- YÊU CẦU 1: NOTIFICATION BAR --- */
add_action('wp_footer', 'nham_course_notification_bar');
function nham_course_notification_bar() {
    // Chỉ hiển thị ở trang khóa học của LearnPress
    if (is_singular('lp_course')) {
        if (is_user_logged_in()) {
            $current_user = wp_get_current_user();
            $msg = "Chào " . esc_html($current_user->display_name) . ", bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?";
        } else {
            $msg = "Đăng nhập để lưu tiến độ học tập!";
        }
        
        // In ra HTML + CSS của thanh thông báo
        echo '<div style="position:fixed; top:0; left:0; width:100%; background:#28a745; color:#fff; text-align:center; padding:12px; z-index:99999; font-size:16px; font-weight:bold; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">' . $msg . '</div>';
        
        // Đẩy nội dung trang xuống một chút để không bị thanh này che mất
        echo '<style>body { padding-top: 45px !important; }</style>';
    }
}


/* --- YÊU CẦU 2: SHORTCODE THỐNG KÊ KHÓA HỌC --- */
add_shortcode('lp_course_info', 'nham_course_info_shortcode');
function nham_course_info_shortcode($atts) {
    // Nhận ID từ shortcode, mặc định là 0
    $atts = shortcode_atts(array('id' => 0), $atts);
    $course_id = intval($atts['id']);
    
    if (!$course_id) return '<p>Vui lòng nhập ID khóa học. Ví dụ: [lp_course_info id="123"]</p>';

    // Lấy object khóa học từ LearnPress
    $course = learn_press_get_course($course_id);
    if (!$course) return '<p>Không tìm thấy khóa học này.</p>';

    // 1. Số lượng bài học
    $lesson_count = $course->count_items('lp_lesson');
    
    // 2. Thời gian dự kiến
    $duration = get_post_meta($course_id, '_lp_duration', true);
    if (empty($duration)) $duration = 'Chưa xác định';

    // 3. Trạng thái người dùng
    $user_status = '<span style="color:red">Chưa đăng ký</span>';
    if (is_user_logged_in()) {
        $user = learn_press_get_current_user();
        $status = $user->get_course_status($course_id);
        
        if ($status == 'enrolled') {
            $user_status = '<span style="color:blue">Đã đăng ký (Đang học)</span>';
        } elseif ($status == 'completed' || $status == 'finished') {
            $user_status = '<span style="color:green">Đã hoàn thành</span>';
        }
    }

    // Gói giao diện trả về
    ob_start();
    ?>
    <div style="background:#f9f9f9; border-left:4px solid #ff9900; padding:15px; margin:20px 0; border-radius:4px;">
        <h4 style="margin-top:0;">Thông tin chi tiết khóa học:</h4>
        <ul style="list-style-type: square; margin-left: 20px;">
            <li><strong>Số lượng bài học:</strong> <?php echo esc_html($lesson_count); ?> bài</li>
            <li><strong>Tổng thời gian dự kiến:</strong> <?php echo esc_html($duration); ?></li>
            <li><strong>Trạng thái của bạn:</strong> <?php echo $user_status; ?></li>
        </ul>
    </div>
    <?php
    return ob_get_clean();
}

/* --- YÊU CẦU 3: TÙY BIẾN CSS NÚT LEARNPRESS (BẢN TRÙM CUỐI) --- */
add_action('wp_head', 'nham_custom_lp_button_css', 999); // Số 999 ép code này load sau cùng
function nham_custom_lp_button_css() {
    ?>
    <style>
        /* Ép mức độ ưu tiên cao nhất bằng html body */
        html body .learn-press .button,
        html body .learn-press a.button,
        html body .learn-press button,
        html body .learn-press-courses .course-item .course-readmore a,
        html body .learn-press-courses .course-item .button,
        html body .related-courses .course-item .button,
        html body .related-courses .course-item a.button,
        html body .course-item a.button,
        html body .lp-button {
            background-color: #ff8c00 !important;
            color: #ffffff !important;
            border: 1px solid #ff8c00 !important;
            border-radius: 5px !important;
            background-image: none !important; /* Xóa màu gradient vàng mặc định nếu có */
            box-shadow: 0 4px 6px rgba(255, 140, 0, 0.3) !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
        }

        html body .learn-press .button:hover,
        html body .learn-press a.button:hover,
        html body .learn-press button:hover,
        html body .learn-press-courses .course-item .course-readmore a:hover,
        html body .learn-press-courses .course-item .button:hover,
        html body .related-courses .course-item .button:hover,
        html body .related-courses .course-item a.button:hover,
        html body .course-item a.button:hover,
        html body .lp-button:hover {
            background-color: #e67e22 !important;
            border-color: #e67e22 !important;
            transform: translateY(-2px) !important;
        }
    </style>
    <?php
}