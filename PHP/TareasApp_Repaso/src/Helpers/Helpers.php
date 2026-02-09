<?php
    function generateId(array $tasks){
        if(empty($tasks)){
            return 1;
        } else {
            $maxId = max(array_map(fn($t) => $t->getId(), $tasks));
            return $maxId + 1;
        }
    }
    
    function validateTask($task){
        if(empty($task)){
            return false;
        }
        return true;
    }
    function tryParseStatus($status){
        return $status === 's';
    }
        
    function validateStatusInput($status){
        return $status === 's' || $status === 'n';
    }
    

    function validateInput($title){
        return !empty(trim($title));
    }
    function validateDate($date){
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
    function validateEmpty($input){
        return empty(trim($input)) ? true : false;
    }

    function getPathTask(){
        return __DIR__ . "/../Data/tasks.json";
    }

?>
?>