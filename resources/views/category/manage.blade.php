@extends('layout.app')

{{-- Content body: main page content --}}

@section('content_body')
    @php
        //dynamic Action
        $currentAction = '';
        if (empty($category->id)) {
            $currentAction = route('category.store');
        } else {
            $currentAction = route('category.update');
        }
    @endphp

    {{-- Themes --}}
    <form action="{{ $currentAction }}" method="post">
        @csrf
        <x-adminlte-card title=" Category Add / Edit" icon="fas fa-lg fa-user-tie" collapsible maximizable>
            <input type="hidden" name="id" value="{{ $category->id }}">
            <x-adminlte-input-date name="name" label="Category Name" value="{{ old('name', $category->name) }}" />
            <x-slot name="footerSlot">
                <x-adminlte-button class="btn-flat w-100" type="submit" label="Submit" theme="success"
                    icon="fas fa-lg fa-save" />
            </x-slot>
        </x-adminlte-card>
    </form>

@stop
