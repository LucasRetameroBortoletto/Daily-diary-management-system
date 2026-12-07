<?php


interface UsersInterface {
    public function fetchPassword($id): string|false;
    public function checkUsers($username): array|false;
    public function changPassword($id, $objeto): void;
    public function createUser($objeto): void;
    public function checkQtdUser(): bool;
}