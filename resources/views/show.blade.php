@extends('model.post')
@section('post')
<div>
    <form method="post"  action="show">
        @csrf
     <input name="login" type="text" placeholder="login" /><br><br>
     <input name="password" type="password" placeholder="password" /><br><br>
     Click here <input name="submit" type="submit" />
        <p>Если нет регистрации <a href="add" >жми сюда</a ></p>
    </form>
 </div>
 @endsection
