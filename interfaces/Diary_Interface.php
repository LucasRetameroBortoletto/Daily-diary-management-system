<?php 
interface DiaryInterface {
    //diary
    public function checkId($id): bool;
    public function createNote($objeto): void;
    public function updateNote($id, $objeto): void;
    public function deleteNote($id): void;
    public function selectNote($id): array;
    public function selectAllNotes(): array;
}