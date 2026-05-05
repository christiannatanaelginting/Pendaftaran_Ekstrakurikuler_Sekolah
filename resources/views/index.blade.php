<!-- Di dalam loop ekstrakurikuler -->
<form action="{{ route('registrations.store') }}" method="POST">
    @csrf
    <input type="hidden" name="ekstrakurikuler_id" value="{{ $ekskul->id }}">
    <button type="submit" class="btn btn-warning w-100">Bergabung Sekarang</button>
</form>
