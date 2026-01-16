<?php

    namespace app\controllers;

    use app\core\Controller;
    use app\models\Student;

    class Auth extends Controller{
        private $email;
        private $password;
        public function __construct()
        {
            $this->email = $_POST['email'];
            $this->password = $_POST['password'];
        }
        public function Autherication(){
            $find = new Student();
            $found = $find->find($this->email);
            if(is_array($found)){
                if(password_verify($this->password, $found['password'])){
                    $_SESSION['user'] = $found['name'];
                    $_SESSION['id'] = $found['id'];
                    $this->redirect('/');
                    
                }else{
                    echo 'wrong';
                }
                
            }
            else{
                    echo 'no good';
                }
        }
    }