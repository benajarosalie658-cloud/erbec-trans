@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-3xl font-bold text-red-600">TEST - Cette vue fonctionne !</h1>
                <p>Nombre d'offres: {{ $offres->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection