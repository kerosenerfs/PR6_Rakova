<?php
interface Storable {
    public function save(): bool;
    public function load(int $id): mixed;
}