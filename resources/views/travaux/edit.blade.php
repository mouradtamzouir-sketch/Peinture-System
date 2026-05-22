<h1>✏️ Edit Travail</h1>

<form method="POST" action="{{ route('travaux.update', $travail->id) }}">
    @csrf
    @method('PUT')

    <input name="title" value="{{ $travail->title }}"><br>
    <input name="price" value="{{ $travail->price }}"><br>
    <textarea name="description">{{ $travail->description }}</textarea><br>

    <button>Update</button>
</form>