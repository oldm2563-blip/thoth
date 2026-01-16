<?php
    namespace app\controllers;

    use app\core\Controller;
    use app\models\Student;
    use app\models\Course;
    use app\models\Enrollment;

    class StudentController extends Controller{
        public function Main(){
            $j=0;
            $this->IsSignedIn();
            $course = new Course();
            $courses = $course->all();
            $id = $_SESSION['id'];
            $en = new Enrollment();
            $ens = $en->getAllBasedOnStudent($id);
            $cour = [];
            for($i = 0 ; $i<count($courses) ; $i++ ){
                $found = false;
                for($x = 0 ; $x<count($ens) ; $x++){
                    if($courses[$i]['id'] === $ens[$x]['course_id']){
                        $found = true;
                        break;
                    }
                    
                }
                if(!$found){
                        $cour[] = $courses[$i];
                    }
                }

            $this->render('dashboard', ['courses' => $cour, 'ens' => $ens]);
        }




        public function LoginForm(){
            $this->SingedIn();
            $this->render('login');
        }



        public function register(){
            $this->SingedIn();
            $this->render('register');
        }


        public function add(){
            $check = new Student();
            $found = $check->exist($_POST);
            if($found > 0){
                $this->redirect('/register');
            }
            else{
            $add = new Student();
            $add->create($_POST['name'], $_POST['email'], $_POST['password']);
            $this->redirect('/login');
            }
        }

        public function enroll(){
            $enroll = new Enrollment();
            $enroll->en($_GET['s'], $_GET['c']);
            $this->redirect('/');
        }

        public function logout(){
            session_destroy();
            $this->redirect('/login');
        }
    }