@extends('layouts.director')

@section('title', 'Revisión de traspasos')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    @include('traspaso-productos._revision-encargado-origen', ['rolPrefix' => 'director'])
</div>
@endsection
