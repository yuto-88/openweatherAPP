<?php
class Car{
    public $brand;
    public $model;
    public $color;

    public function getInfo(){
        return"ブランド:".$this->brand."、モデル:".$this->model."、色:".$this->color;

    }
}

$car=new Car();
$car->brand="トヨタ";
$car->model="カムリ";
$car->color="シルバー";

echo $car->getInfo();//"ブランド:トヨタ、モデル:、カムリ、色:シルバー"と出力されます


class Person{
    public $name;
    public $age;


    public function _construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }
}

$person=new Person("太郎",25);
echo $person->name;//"太郎"と出力されます
echo $person->age;//25と出力されます


class FileWriter{
    private $file;

    public function __construct($filename){
        $this->file=fopen($filename,"w");
    }

    public function write($content){
        fwrite($this->file,$content);
    }

    public function __destruct(){
        fclose($this->file);
    }
}

$writer=new FileWriter('sample.txt');
$writer->write('Hello,world!');
//オブジェクトが破棄されると、デストラクタが呼びされ、ファイルがクローズされます