<?php
trait Timestampable {
    private ?string $createdAt = null;

    public function setCreatedAt(): void {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }
}