@extends('model.post')
@section('post')
<div>
    <?php
    $text="";
    ?>
    <form method="POST"  action="show">
        @csrf
     <input name="login" type="text" placeholder="login" /><br><br>
     <input name="password" type="password" placeholder="password" /><br><br>
     <input name="pass_ver" type="password" placeholder="password_verify" /><br><br><p><?php echo $text; ?></p>
     <input name="email" type="email" placeholder="example@mail.com" /><br><br>
     Click here <input name="submit" type="submit" />

    </form>
 </div>
 @endsection
