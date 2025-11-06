<?php
interface Media {
    public function play();
}

class Music implements Media {
    private $songTitle;

    public function __construct($songTitle) {
        $this->songTitle = $songTitle;
    }

    public function play() {
        echo "{$this->songTitle}を再生中\n";
    }
}

class Video implements Media {
    private $videoTitle;

    public function __construct($videoTitle) {
        $this->videoTitle = $videoTitle;
    }

    public function play() {
        echo "{$this->videoTitle}を再生中\n";
    }
}

class Podcast implements Media {
    private $episodeTitle;

    public function __construct($episodeTitle) {
        $this->episodeTitle = $episodeTitle;
    }

    public function play() {
        echo "ポッドキャストの「{$this->episodeTitle}」を再生中\n";
    }
}

$music = new Music("貴方の恋人になりたいのです");
$video = new Video("鬼滅の刃");
$podcast = new Podcast("Vtube");

$music->play();
$video->play();
$podcast->play();
?>