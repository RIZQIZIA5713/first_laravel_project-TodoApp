@extends('layouts.apps')

@section('content')
<div class="flex flex-col w-full max-w-xl h-200 bg-white rounded-2xl shadow-lg p-6">
    <div class="flex justify-end mb-4">
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 cursor-pointer">logout</button>
        </form>
    </div>
    <div class="flex justify-center mb-9">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="w-10 mr-2">
        <h1 class="text-4xl font-bold text-center text-gray-800"> TodoAja</h1>
    </div>

    <div class="flex w-full mb-5 gap-2 items-center">
        <input type="text" name="todo-search" id="todo-search" placeholder="Cari..." class="px-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-400 w-full">

        <button onclick="openModal(null, null, 'create')" class="w-13 h-12 transition-colors duration-300 transform bg-blue-600 rounded-full hover:bg-blue-500 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-80 cursor-pointer"><i class="fa-solid fa-plus text-white text-2xl"></i></button>
    </div>

    <div class="flex-1 overflow-y-auto space-y-2 pr-1" id="todo-container">
        <ul id="todoCategories-list" class="w-full space-y-2 p-1">
            <!-- Todo Categories List -->
        </ul>
    </div>

    <div id="myModal" class="fixed inset-0 z-50 hidden backdrop-blur-sm bg-black/30">
        <div id="modalContent" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl shadow-lg w-96 p-6">
            <!-- Modal Content -->
        </div>
    </div>
</div>

<script>
    function fetchTodoCategories(query = '') {
        $.ajax({
            url: '/backend/todo-categories',
            type: 'GET',
            data: {
                q: query
            },
            dataType: 'json',
            success: function(data) {
                let rows = '';
                if (data.length > 0) {
                    $.each(data, function(index, todo_categories) {
                        rows += `
                        <li class="bg-gray-50 px-4 py-3 rounded-xl shadow space-y-1">
                            <div class="flex items-center">
                                <div class="flex flex-col gap-1 w-full">
                                    <h3 class="font-semibold text-lg text-gray-800"><a href="/todos/${todo_categories.id}">${todo_categories.name}</a></h3>
                                </div>
                                <div class="flex text-xl gap-4">
                                    <div onclick="openModal(${todo_categories.id}, '${todo_categories.name}', 'edit')"><i class="fa-solid fa-pen-to-square text-yellow-400 cursor-pointer"></i></div>
                                    <div onclick="openModal(${todo_categories.id}, '${todo_categories.name}', 'delete')"><i class="fa-solid fa-trash text-red-600 cursor-pointer"></i></div>
                                </div>
                            </div>
                        </li>
                    `;
                    });
                } else {
                    rows = `<li class="text-center text-gray-500">Tidak ada hasil</li>`;
                }
                $('#todoCategories-list').html(rows);
            },
            error: function(xhr, status, error) {
                console.log(xhr.responseText);
                alert('Gagal mengambil data kategori todo');
            }
        });
    }

    $(document).ready(function() {
        // Pertama kali load semua kategori
        fetchTodoCategories();

        // Saat user ngetik di input search
        $('#todoCategories-search').on('keyup', function() {
            let keyword = $(this).val();
            fetchTodoCategories(keyword);
        });
    });

    function openModal(id, name, type) {
        $('#myModal').fadeIn();

        if (type == 'create') {
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-4 mt-2">Tambah Kategori</h1>
            <form action="/backend/todo-categories/" method="POST" class="flex flex-col gap-2 mb-5">
                @csrf
                <input type="text" name="name" id="name" placeholder="Nama Kategori" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">Tambah Kategori</button>
            </form>
            <button onclick="closeModal()" id="closeModal" class="absolute top-1 right-3 text-gray-500 hover:text-red-500 text-xl"><i class="fa-solid fa-xmark text-sm"></i></button>
            `);
        } else if (type == 'edit') {
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-4">Edit Kategori</h1>
            <form action="/backend/todo-categories/${id}" method="POST" class="flex flex-col gap-2 mb-5">
                @csrf
                @method('PUT')
                <input type="text" name="name" id="name" placeholder="Nama Kategori" value="${name}" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">Ubah Kategori</button>
            </form>
            <button onclick="closeModal()" id="closeModal" class="absolute top-1 right-3 text-gray-500 hover:text-red-500 text-xl"><i class="fa-solid fa-xmark text-sm"></i></button>
        `);
        } else if (type == 'delete') {
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Konfirmasi</h1>
            <p class="text-gray-700 mb-6">Apakah kamu yakin ingin menghapus kategori ${name}?</p>
            <div class="flex justify-end gap-2">
                <button onclick="closeModal()" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 cursor-pointer">Batal</button>

                <form action="/backend/todo-categories/${id}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 ml-1 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900 cursor-pointer">Ya</button>
                </form>
            </div>
        `);
        };
    };

    function closeModal(data) {
        $('#myModal').fadeOut();
    };

    $(document).ready(function() {

        // Klik di luar modal menutupnya
        $(window).on('click', function(e) {
            if ($(e.target).is('#myModal')) {
                $('#myModal').fadeOut();
            };
        });
    });
</script>
@endsection