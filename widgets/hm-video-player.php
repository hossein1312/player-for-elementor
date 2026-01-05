<?php
if (!defined('ABSPATH')) exit;

// فقط وقتی المنتور کاملاً لود شده، کلاس رو تعریف کن
if (!class_exists('\Elementor\Widget_Base')) {
    return;
}

class HM_Video_Player_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'hm-video-player'; }
    public function get_title() { return 'HM Video Player'; }
    public function get_icon() { return 'eicon-video-camera'; }
    public function get_categories() { return ['basic']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Video Settings']);
        $this->add_control('video_url', [
            'label' => 'Video URL',
            'type' => \Elementor\Controls_Manager::TEXT,
			'dynamic' => [
					'active' => true
				],
            'placeholder' => 'https://example.com/video.mp4',
            'default' => ['url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4'],
            'label_block' => true,
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $url = esc_url($settings['video_url']['url']);
        if (!$url) return;

        $id = 'hm-player-video-' . $this->get_id();
        ?>
        <div class="hm-player-section">
            <div class="hm-player-media-container">
                <video id="<?= $id ?>" class="hm-player-video" preload="metadata">
                    <source src="<?= $url ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="hm-player-controls">
                <button class="hm-player-btn hm-player-btn-small" data-action="playpause" data-target="<?= $id ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                </button>
                <button class="hm-player-btn hm-player-btn-small" data-action="stop" data-target="<?= $id ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="6" width="12" height="12"/></svg>
                </button>

                <div class="hm-player-progress-container">
                    <span class="hm-player-time" data-current="<?= $id ?>">0:00</span>
                    <div class="hm-player-progress-bar" data-seek="<?= $id ?>">
                        <div class="hm-player-progress" id="<?= $id ?>-progress"></div>
                    </div>
                    <span class="hm-player-time" data-duration="<?= $id ?>">0:00</span>
                </div>

                <div class="hm-player-volume-container">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/>
                    </svg>
                    <div class="hm-player-volume-slider">
                        <div class="hm-player-volume-level" id="<?= $id ?>-volumelevel"></div>
                        <input type="range" class="hm-player-range" data-volume="<?= $id ?>" min="0" max="100" value="100">
                    </div>
                </div>

                <button class="hm-player-btn hm-player-btn-small" data-action="fullscreen" data-target="<?= $id ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/>
                    </svg>
                </button>
            </div>
        </div>
        <?php
    }
}

add_action('elementor/widgets/register', function($widgets_manager) {
    $widgets_manager->register(new \HM_Video_Player_Widget());
});