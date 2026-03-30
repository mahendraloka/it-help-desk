@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Daftar User</h1>

    {{-- Card Tambah & Import --}}
    <div class="bg-white rounded-xl shadow-md p-6 mb-6 border border-gray-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
            <a href="{{ route('user.create') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition shadow text-sm w-full md:w-auto text-center">
                + Tambah Karyawan
            </a>

            <form action="{{ route('user.import.form') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-start sm:items-center w-full md:w-auto">
                @csrf
                <input type="file" name="csv_file" id="csv_file" accept=".csv"
                    class="block text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100
                        focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-50"
                    required>
                <button type="submit"
                    class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 4v16h16V4H4zm8 4v8m0 0l-3-3m3 3l3-3"></path>
                    </svg>
                    Import CSV
                </button>
            </form>
        </div>

        @if ($errors->has('csv_file'))
            <p class="text-red-500 text-sm mt-2">{{ $errors->first('csv_file') }}</p>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Pagination Controls --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 gap-4">
        <div class="flex w-full md:w-1/3 gap-2">
            <input id="searchInput" type="text" placeholder="Cari NIK atau Nama..." 
                class="flex-1 border border-gray-300 rounded-md px-4 py-2 text-sm" />
            <button id="resetSearchBtn" type="button"
                class="bg-gray-200 text-gray-700 px-3 py-2 rounded-md text-sm hover:bg-gray-300 transition">
                Reset
            </button>
        </div>
        <div class="text-sm text-gray-600">
            Tampilkan 
            <select id="rowsPerPage" class="border border-gray-300 rounded-md px-2 py-1 text-sm">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
            </select> data
        </div>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200 text-sm" id="userTable">
            <thead class="bg-gradient-to-r from-blue-600 to-blue-500 text-white sticky top-0 z-10">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold uppercase tracking-wider">NIK</th>
                    <th class="px-6 py-3 text-left font-semibold tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left font-semibold tracking-wider">Grup</th>
                    <th class="px-6 py-3 text-center font-semibold tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200" id="userTableBody">
                @foreach ($users as $user)
                <tr class="user-row hover:bg-blue-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $user->nik }}</td>
                    <td class="px-6 py-4">{{ $user->nama }}</td>
                    <td class="px-6 py-4 text-gray-700 font-medium">{{ $user->grup }}</td>
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('user.destroy', $user->nik) }}" method="POST" class="delete-form inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-full text-sm shadow-sm transition delete-button">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div id="paginationControls" class="flex justify-end mt-4 space-x-1 text-sm text-gray-600"></div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#3085d6'
        });
    });
</script>
@endif

<script>
    const rows = Array.from(document.querySelectorAll('.user-row'));
    const searchInput = document.getElementById('searchInput');
    const resetBtn = document.getElementById('resetSearchBtn');
    const rowsPerPageSelect = document.getElementById('rowsPerPage');
    const pagination = document.getElementById('paginationControls');
    let currentPage = 1;

    function filterRows() {
        const keyword = searchInput.value.toLowerCase();
        return rows.filter(row => {
            const nik = row.children[0].textContent.toLowerCase();
            const nama = row.children[1].textContent.toLowerCase();
            return nik.includes(keyword) || nama.includes(keyword);
        });
    }

    function renderTable() {
        const perPage = parseInt(rowsPerPageSelect.value);
        const filtered = filterRows();
        const totalPages = Math.ceil(filtered.length / perPage);
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;

        rows.forEach(row => row.style.display = 'none');
        filtered.slice(start, end).forEach(row => row.style.display = '');

        renderPagination(totalPages);
    }

    function renderPagination(total) {
        pagination.innerHTML = '';
        for (let i = 1; i <= total; i++) {
            const btn = document.createElement('button');
            btn.textContent = i;
            btn.className = `px-3 py-1 rounded-md ${i === currentPage ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300'}`;
            btn.addEventListener('click', () => {
                currentPage = i;
                renderTable();
            });
            pagination.appendChild(btn);
        }
    }

    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        currentPage = 1;
        renderTable();
    });

    rowsPerPageSelect.addEventListener('change', () => {
        currentPage = 1;
        renderTable();
    });

    document.addEventListener('DOMContentLoaded', renderTable);

    // SweetAlert delete
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data user akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection
