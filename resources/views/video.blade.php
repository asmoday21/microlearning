@extends('layouts.app')

@section('content')
<h1>Video Pembelajaran</h1>
<p>Tonton video microlearning berikut:</p>

<div class="video-wrapper">
    <iframe
        src="https://www.youtube.com/embed/VIDEO_ID"
        frameborder="0"
        allowfullscreen>
    </iframe>
</div>
@endsection
