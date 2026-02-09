<?php
        class Task{
                
                public $id;
                public $title;
                public $description;
                public $status;
                public $date;
                
                static $tasks = array();
                
                public function __construct($id, $title, $description, $status, $date){
                        $this->id = $id;
                        $this->title = $title;
                        $this->description = $description;
                        $this->status = $status;
                        $this->date = $date;
                
                }

                function toString(){
                        echo "ID: " . ($this->id ?? 'Unknown') . "\n";
                        echo "Title: " . (!empty($this->title) ? $this->title : 'Unknown') . " " . "\n";
                        echo "Description: " . (!empty($this->description) ? $this->description : 'Unknown') . "\n";
                        echo "Status: " . ($this->status === true ? "Completada":
                                        ($this->status === false ? "Pendiente": 'Unknown')) . "\n";
                        echo "Date: " . (!empty($this->date) ? $this->date : 'Unknown') . "\n";
                        echo "-------------------\n";
                }

                public function getId(){
                        return $this->id;
                }

                public function setId($id){
                        $this->id = $id;
                }

                public function getTitle(){
                        return $this->title;
                }

                public function setTitle($title){
                        $this->title = $title;
                }

                public function getDescription(){
                        return $this->description;
                }

                public function setDescription($description){
                        $this->description = $description;
                }

                public function getStatus(){
                        return $this->status;
                }

                public function setStatus($status){
                        $this->status = $status;
                }

                public function getDate(){
                        return $this->date;
                }

                public function setDate($date){
                        $this->date = $date;
                }
        }
?>