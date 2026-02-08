@extends('model.post')
@section('post')
<div>
    <div align='right'>
        <form action="add" method="get"><button type="submit">register</button> </form>
        <form action="show" method="get"><button type="submit">show</button></form>
         <form action="change" method="get"><button type="submit">change</button></form>
         <form action="quit" method="get"><button type="submit">quit</button></form>

</div>
<div><h1 align="center">Wellcome to our site</h1></div>

   {{-- <input type="text" name="" value='show' />
   <input type="text" name="" />
   <input type="text" name="" />
   <input type="text" name="" />
</div> --}}

@endsection
