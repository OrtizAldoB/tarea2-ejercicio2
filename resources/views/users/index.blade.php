@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl font-bold mb-8 text-gray-800">Gestor de Usuarios</h1>
        
        <livewire:user-manager />
    </div>
</div>
@endsection
