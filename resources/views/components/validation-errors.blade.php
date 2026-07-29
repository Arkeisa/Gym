@if($errors->any())
<div class="bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl text-base mb-6 font-bold">
    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
@endif
