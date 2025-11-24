@extends('layout')

@section('title')Reviews @endsection

@section('main_content')
    <h1>Review form</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="post" action="review/check">
        @csrf
        <input type="email" name="email" id="email" placeholder="Enter your email" class="form-control"><br>
        <input type="text" name="subject" id="subject" placeholder="Enter review" class="form-control"><br>
        <textarea name="message" id="message" placeholder="Enter your message" class="form-control"></textarea><br>
        <button type="submit" class="btn btn-success">Send </button>
    </form>
    <br>
    <br>
    <br>
    <h2>All reviews</h2>
    @foreach($reviews as $el)
        <div class="alert alert-warning">
            <h3>{{ $el->subject }}</h3>
            <p>{{ $el->email }}</p>
            <p>{{ $el->message }}</p>
        </div>
    @endforeach
@endsection
