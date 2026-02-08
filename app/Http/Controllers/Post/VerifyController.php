<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
class VerifyController extends Controller
{
    public function __invoke(){

        $post = Post::all();
        $login=$_POST['login'];
        $password=$_POST['password'];
        $password_verify=$_POST['pass_ver'];
        $email=$_POST['email'];
        // if(!$password===$password_verify){
        //     $text="Wrong password!";header('Location: add');
        // }

        $password=md5($password);
        // Post::create("INSERT INTO users('login','password','email' VALUES($login,$password,$email)");
        Post::create([
            'login'=>$login,
            'password'=>$password,
            'email'=>$email
        ]

        );}

        // if($one_log==NULL)
        // header('Location:add');
        // header('Location:home');
    // }
}
