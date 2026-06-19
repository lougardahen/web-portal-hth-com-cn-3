<?php

namespace App\Helpers;

class LinkCard
{
    private string $url;

    private string $title;

    private string $description;

    private string $thumbnail;

    private bool $isExternal;

    private array $allowedTags = [
        'title' => ['class', 'id'],
        'p' => ['class'],
        'a' => ['href', 'target', 'rel', 'class'],
        'img' => ['src', 'alt', 'class', 'width', 'height'],
        'span' => ['class'],
        'div' => ['class', 'id'],
    ];

    public function __construct(
        string $url = 'https://web-portal-hth.com.cn',
        string $title = '华体会',
        string $description = '华体会官方门户，提供最新体育资讯与在线服务。',
        string $thumbnail = '',
        bool $isExternal = true
    ) {
        $this->url = $this->sanitize($url);
        $this->title = $this->sanitize($title);
        $this->description = $this->sanitize($description);
        $this->thumbnail = $this->sanitize($thumbnail);
        $this->isExternal = $isExternal;
    }

    private function sanitize(string $input): string
    {
        return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function setTitle(string $title): self
    {
        $this->title = $this->sanitize($title);
        return $this;
    }

    public function setDescription(string $desc): self
    {
        $this->description = $this->sanitize($desc);
        return $this;
    }

    public function setThumbnail(string $url): self
    {
        $this->thumbnail = $this->sanitize($url);
        return $this;
    }

    public function setExternal(bool $flag): self
    {
        $this->isExternal = $flag;
        return $this;
    }

    public function render(): string
    {
        $target = $this->isExternal ? '_blank' : '_self';
        $rel = $this->isExternal ? 'noopener noreferrer' : '';

        $imgHtml = '';
        if (!empty($this->thumbnail)) {
            $imgHtml = sprintf(
                '<img src="%s" alt="%s" class="link-card-thumbnail" width="120" height="80" />',
                $this->thumbnail,
                $this->title
            );
        }

        return sprintf(
            '<div class="link-card">%s<a href="%s" target="%s" rel="%s" class="link-card-body"><span class="link-card-title">%s</span><p class="link-card-desc">%s</p></a></div>',
            $imgHtml,
            $this->url,
            $target,
            $rel,
            $this->title,
            $this->description
        );
    }

    public static function createDefault(): self
    {
        return new self(
            'https://web-portal-hth.com.cn',
            '华体会',
            '华体会官方门户，提供最新体育资讯与在线服务。'
        );
    }

    public static function createFromArray(array $data): self
    {
        $card = new self();
        if (isset($data['url'])) {
            $card->url = $card->sanitize($data['url']);
        }
        if (isset($data['title'])) {
            $card->title = $card->sanitize($data['title']);
        }
        if (isset($data['description'])) {
            $card->description = $card->sanitize($data['description']);
        }
        if (isset($data['thumbnail'])) {
            $card->thumbnail = $card->sanitize($data['thumbnail']);
        }
        if (isset($data['is_external'])) {
            $card->isExternal = (bool) $data['is_external'];
        }
        return $card;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}