<?php 

class Diary {

    private $title;
    private $note;


    public function __construct($title,$note)
    {
        $this->note=$note;
        $this->title=$title;
    }
    

    //getters
    public function getTitle(): string 
    {
        return $this->title;
    }
    public function getNote(): string 
    {
        return $this->note;
    }



}