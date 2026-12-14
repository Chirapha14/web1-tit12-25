@extends('layout.app')


@section( 'title', 'สร้างการ์ดอวยพร')


@section('content')
    <h1>สร้างการ์ดอวยพร</h1>
    <form action="{{ route('card.index') }}" method="get">
        <label for="">ส่งถึง</label>
        <input type="text" name ="to" required>
        
        <br>


        <label for="">จาก</label>
        <input type="text" name ="from" required>
        
        <br>


        <label for="">คำอวยพร</label>
        <input type="text" name="wish" required>


        <br>
        <button type="submit">สร้างการ์ด</button>


    </form>
@endsection