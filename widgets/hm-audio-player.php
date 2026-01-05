<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit;

class HM_Audio_Player_Widget extends Widget_Base {

  public function get_name() { return 'hm-audio-player'; }
  public function get_title() { return 'HM Audio Player'; }
  public function get_icon() { return 'eicon-music'; }
  public function get_categories() { return ['basic']; }

  protected function register_controls() {
    $this->start_controls_section('content', ['label' => 'Audio Settings']);
    $this->add_control('audio_url', [
      'label' => 'Audio URL',
      'type' => Controls_Manager::TEXT,
	  'dynamic' => [
					'active' => true
		],
      'placeholder' => 'https://example.com/audio.mp3',
      'default' => ['url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'],
      'label_block' => true,
    ]);
    $this->end_controls_section();
  }

  protected function render() {
    $settings = $this->get_settings_for_display();
    $url = esc_url($settings['audio_url']['url']);
    if (!$url) return;

    $id = 'hm-player-audio-' . $this->get_id();
    ?>
    <div class="hm-player-section">
      <div class="hm-player-media-container">
        <div class="hm-player-audio-visual"></div>
        <audio id="<?= $id ?>" class="hm-player-audio" preload="metadata">
          <source src="<?= $url ?>" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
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
      </div>
    </div>
    <?php
  }
}

