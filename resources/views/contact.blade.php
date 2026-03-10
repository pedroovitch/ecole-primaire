@extends('layouts.app')

@section('content')

<h2>Contact</h2>

<div style="display:flex; gap:30px; align-items:flex-start;">

<div>
<img src="https://picsum.photos/300/200">
</div>

<div>

<form>

<label>Nom</label><br>
<input type="text"><br><br>

<label>Email</label><br>
<input type="email"><br><br>

<label>Message</label><br>
<textarea rows="5"></textarea><br><br>

<button type="submit">Envoyer</button>

</form>

</div>

</div>

@endsection