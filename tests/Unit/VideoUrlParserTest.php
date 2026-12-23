<?php

namespace Tests\Unit;

use App\Services\VideoUrlParser;
use Tests\TestCase;

class VideoUrlParserTest extends TestCase
{
    public function test_it_reads_youtube_and_vimeo_links(): void
    {
        $parser = new VideoUrlParser;

        $youtube = $parser->parse('https://www.youtube.com/watch?v=aqz-KE-bpKQ');
        $vimeo = $parser->parse('https://vimeo.com/76979871');

        $this->assertSame('youtube', $youtube['provider']);
        $this->assertSame('aqz-KE-bpKQ', $youtube['id']);
        $this->assertSame('vimeo', $vimeo['provider']);
        $this->assertSame('76979871', $vimeo['id']);
        $this->assertNull($parser->parse('https://example.com/film'));
    }
}
