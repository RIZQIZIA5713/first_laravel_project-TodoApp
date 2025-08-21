@extends('layouts.apps')

@section('content')
<div class="flex flex-col w-full max-w-xl h-200 bg-white rounded-2xl shadow-lg p-6">
    <div class="flex justify-between mb-4">
        <a href="/" class="flex items-center justify-center w-10 h-10 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 cursor-pointer"><i class="fa-solid fa-circle-left text-lg"></i></a>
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

        <button onclick="openModal(null, null, null, 'create')" class="w-13 h-12 transition-colors duration-300 transform bg-blue-600 rounded-full hover:bg-blue-500 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-80 cursor-pointer"><i class="fa-solid fa-plus text-white text-2xl"></i></button>
    </div>

    <!-- Todo list -->
    <div class="flex-1 overflow-y-auto space-y-2 pr-1" id="todo-container">
        <ul id="todo-list" class="w-full space-y-2 p-1">
            <!-- Todo List -->
        </ul>
    </div>

    <div id="myModal" class="fixed inset-0 z-50 hidden backdrop-blur-sm bg-black/30">
        <div id="modalContent" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl shadow-lg w-96 p-6">
            <!-- Modal Content -->
        </div>
    </div>
</div>

<script>
    function formatDateTime(datetimeString) {
        const date = new Date(datetimeString);
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        const dayName = days[date.getDay()];
        const day = date.getDate();
        const month = months[date.getMonth()];
        const year = date.getFullYear();

        const hours = date.getHours().toString().padStart(2, '0');
        const minutes = date.getMinutes().toString().padStart(2, '0');

        return `${dayName}, ${day} ${month} ${year} ${hours}:${minutes}`;
    }

    function fetchTodos(query = '') {
        let categoryId = "{{ $category_id }}";
        console.log(categoryId);

        $.ajax({
            url: `/backend/todos?category_id=${categoryId}`,
            type: 'GET',
            data: {
                q: query
            },
            dataType: 'json',
            success: function(data) {
                let rows = '';
                if (data.length > 0) {
                    $.each(data, function(index, todo) {
                        rows += `
                        <li class="bg-gray-50 px-4 py-3 rounded-xl shadow space-y-1">
                            <div class="flex items-center">
                                <form action="" class="mr-3">
                                
                                    <label class="inline-flex items-center cursor-pointer select-none">
                                        <input type="checkbox" onchange="check_todo(${todo.id})" class="peer hidden" ${todo.done == 1 ? 'checked' : ''}>
                                        <div class="w-6 h-6 rounded-full border-2 border-gray-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-check text-sm text-white hidden peer-checked:block items-center"></i>
                                        </div>
                                    </label>
                                </form>
                                <div class="flex flex-col gap-1 w-full ${todo.done == 1 ? 'line-through' : ''}">
                                    <h3 class="font-semibold text-lg text-gray-800">${todo.todo}</h3>
                                    <p class="text-gray-600 text-sm">${todo.keterangan}</p>
                                </div>
                                <div class="flex text-xl gap-4">
                                    <div onclick="openModal(${todo.id}, '${todo.todo}', '${todo.keterangan}', 'edit')"><i class="fa-solid fa-pen-to-square text-yellow-400 cursor-pointer"></i></div>

                                    <div onclick="openModal(${todo.id}, '${todo.todo}', '${todo.keterangan}', 'delete')"><i class="fa-solid fa-trash text-red-600 cursor-pointer"></i></div>
                                </div>
                            </div>
                            <div class="flex gap-5 items-center text-xs text-gray-500 mt-3">
                                <span>📅 ${formatDateTime(todo.created_at)}</span>
                                <span>🏷️ ${todo.category_name}</span>
                            </div>
                        </li>
                    `;
                    });
                } else {
                    rows = `<li class="text-center text-gray-500">Tidak ada hasil</li>`;
                }
                $('#todo-list').html(rows);
            },
            error: function() {
                alert('Gagal mengambil data todo');
            }
        });
    }

    function check_todo(id) {
        console.log(id);

        $.ajax({
            url: `/backend/todos/${id}/check`,
            type: 'POST',
            dataType: 'json',
            headers: {
                'x-csrf-token': "{{ csrf_token() }}"
            },
            success: function(data) {
                fetchTodos();
            }
        });
    }

    $(document).ready(function() {
        fetchTodos(); // Ambil semua saat pertama kali

        // Event saat user mengetik
        $('#todo-search').on('keyup', function() {
            let keyword = $(this).val();
            fetchTodos(keyword);
        });
    });

    function fetchCategories(selectedId = null) {
        let categoryId = "{{ $category_id }}";
        $.ajax({
            url: '/backend/todo-categories',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                let options = '<option selected hidden>-- Pilih Kategori --</option>';
                $.each(data, function(index, category) {
                    let selected = (categoryId == category.id) ? 'selected' : '';
                    options += `<option value="${category.id}" ${selected}>${category.name}</option>`;
                });
                $('#select-category').html(options);
            },
            error: function() {
                alert('Gagal mengambil data kategori');
            }
        });
    }

    function openModal(id, todo, keterangan, type, categoryId = null) {
        $('#myModal').fadeIn();

        if (type == 'create') {
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-4 mt-2">Tambah Tugas</h1>
            <form action="/backend/todos" method="POST" class="flex flex-col gap-2 mb-5">
                @csrf
                <input type="text" name="todo" id="todo" placeholder="Tugas" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <input type="text" name="keterangan" id="keterangan" placeholder="Keterangan" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <div class="relative">
                    <select name="category_id" id="select-category" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 appearance-none pr-10 w-full">
                        <option selected hidden>-- Pilih Kategori --</option>
                    </select>
                    <span class="absolute right-5 top-1/2 transform -translate-y-1/2 text-gray-500 pointer-events-none">
                        <i class="fa-solid fa-angle-down"></i>
                    </span>
                </div>

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">Tambah Tugas</button>
            </form>
            `)
            fetchCategories();
        } else if (type == 'edit') {
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-4">Edit Kategori</h1>
            <form action="/backend/todos/${id}" method="POST" class="flex flex-col gap-2 mb-5">
                @csrf
                @method('put')
                <input type="text" name="todo" id="todo" placeholder="Tugas" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" value="${todo}" required>
                <input type="text" name="keterangan" id="keterangan" placeholder="Keterangan" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400" value="${keterangan}" required>
                <div class="relative">
                    <select name="category_id" id="select-category" class="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-400 appearance-none pr-10 w-full">
                        <option selected hidden>-- Pilih Kategori --</option>
                    </select>
                    <span class="absolute right-5 top-1/2 transform -translate-y-1/2 text-gray-500 pointer-events-none">
                        <i class="fa-solid fa-angle-down"></i>
                    </span>
                </div>

                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-xl hover:bg-blue-600">Update Tugas</button>
            </form>
        `);
            fetchCategories(categoryId);
        } else if (type == 'delete') {
            let categoryId = "{{ $category_id }}";
            $('#modalContent').html(`
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Konfirmasi</h1>
            <p class="text-gray-700 mb-6">Apakah kamu yakin ingin menghapus todo ${todo}?</p>
            <div class="flex justify-end gap-2">
                <button onclick="closeModal()" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 cursor-pointer">Batal</button>

                <form action="/backend/todos/${id}" method="post">
                    @csrf
                    @method('delete')
                    <input type="hidden" name="category_id" value="${categoryId}">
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