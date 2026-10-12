@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="container" style="padding-top: 48px;">
        <h1>Layout berhasil 🎉</h1>
        @guest <p>Kamu sedang sebagai Guest.</p> @endguest
    </div>
@endsection          




  