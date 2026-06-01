<?php

class DB{
    protected $dsn= 'mysql:host=localhost;dbname=school;';
    protected $pdo;
    protected $table;

    function __construct($table) {
       $this->table=$table;
       $this->pdo=new PDO($this->dsn,'root','');
    }
    function all(... $args){
        $sql = "SELECT * FROM $this->table ";

        if(isset($args[0])){
        if(is_array($args[0])){
            $tmp=[];
            foreach($args[0] as $idx =>$val){
                $tmp[]="`$idx`='$val'";
            }
            $sql .=" WHERE ".join(" AND ",$tmp);
        }else{
            $sql .=$args[0];
        }
    }
        if(isset($args[1])){
            $sql .= " " .$args[1];
        }
        echo $sql;
    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    }
    
    function find($arg){
    $sql = "SELECT * FROM $this->table ";

    if(is_array($arg)){
            $tmp=[];
            foreach($arg as $idx =>$val){
                $tmp[]="`$idx`='$val'";
            }
            $sql .=" WHERE ".join(" AND ",$tmp);
        }else{
            $sql .=" WHERE `id`= '$arg'";
        }
        echo $sql;
    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }


  function save($arg){

        if(isset($arg['id'])){
            $this->update($arg);
        }else{
            $this->insert($arg);
        }

    }

function insert($arg){

$key=array_keys($arg);
$sql="INSERT INTO $this->table (`". join("`,`",$keys) . "`)VALUES('". join("','",$arg) . "')";
 echo $sql;
 return $this->pdo->exec($sql);
    
}
function update($arg){
    $sql="UPDATE $this->table SET";
    $tmp=[];
    foreach($arg as $key=> $val){
        $tmp[]="`$key`='$val'";
    }
    $sql .= join(",",$tmp);
    $sql .="WHERE `id`='{$arg['id']}'";

    echo $sql;
    return $this->pdo->exec($sql);
}
function delete($arg){
    $sql="DELETE FROM $this->table ";
    if(is_array($arg)){
        $tmp=[];
        foreach($arg as $key=> $val){
            $tmp[]="`$key`='$val'";
        }
        $sql .="WHERE " . join(" AND ",$tmp);
    }else{
        $sql .="WHERE  `id`='$arg'";
    }
    echo $sql;
    return $this->pdo->exec($sql);
}
}
$status=new DB('status');
$scores=new DB('student_scores');
// echo"<pre>";
// print_r($status->all());
// echo"</pre>";
// echo"<pre>";
// print_r($scores->all(['score'=>64]));
// echo"</pre>";
// echo"<pre>";
// print_r($scores->all(" LIMIT 3,5"));
// echo"</pre>";
// echo"<pre>";
// print_r($scores->all("WHERE `score`>60","LIMIT 3,5"));
// echo"</pre>";

// echo"<pre>";
// print_r($status->find(3));
// echo"</pre>";
// echo"<pre>";
// print_r($status->find(['status'=>'補結']));
// echo"</pre>";
// echo"<pre>";
// print_r($scores->find(['school_num'=>'911005']));
// echo"</pre>";

$status->save(['code'=>'301','student'=>'退學']);


?>