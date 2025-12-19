@extends('layout.app')

@section('plugins.Datatables', true)


@section('content_body')

    {{-- Setup data for datatables --}}
    @php
        // dd($categories);
        $heads = [
            '',
            'Name',
            ['label' => 'Actions', 'no-export' => true],
        ];

        $btnEdit = '';
        $btnDelete = '';
        $btnDetail = '';
        
        $category_temp = [];
        foreach ($categories as $key => $category) {
            // dd($category->name);

            $btnDetail =
                '<a href="categories/detail/' .
                $category->id .
                '"><button class="btn btn-xs btn-default text-teal mx-1 shadow" title="Details"><i class="fa fa-lg fa-fw fa-eye"></i></button></a>';
            $btnEdit =
                '<a href="categories/manage/' .
                $category->id .
                '"><button class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit"><i class="fa fa-lg fa-fw fa-pen"></i></button></a>';
            $btnDelete =
                '<a href="categories/delete/' .
                $category->id .
                '" onclick="return confirm(\'Are you sure you want to delete this Category?\')"><button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete"><i class="fa fa-lg fa-fw fa-trash"></i></button></a>';
            
            $category_temp[] = [
                $key + 1,
                $category->name,
                '<nobr>' . $btnEdit . $btnDelete . '</nobr>',
            ];
        }

        $config = [
            'data' => $category_temp,
            'order' => [[0, 'asc']],
            'columns' => [null, null, ['orderable' => false]],
        ];
        //dd($config['data']);
    @endphp


    {{-- Themes --}}
    <x-adminlte-card title="Category Data" icon="fas fa-lg fa-user-tie" collapsible maximizable>
        <a href="categories/manage" class="btn btn-xs btn-primary mb-3 w-100" title="Add Data"><i
                class="fa fa-lg fa-fw fa-plus"></i>Add</a>
        <x-adminlte-datatable id="table_user" :heads="$heads" :config="$config" head-theme="dark" bordered hoverable
            compressed beautify />
    </x-adminlte-card>

@stop