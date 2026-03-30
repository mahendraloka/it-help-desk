@extends('layouts.admin')

@section('content')
<div x-data="ticketDashboard()" x-init="init()" class="min-h-screen">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Dashboard</h2>

    <div class="bg-white p-6 rounded-md shadow-lg">
        <h2 class="text-gray-600 font-semibold pb-4">Daftar Laporan</h2>

        <!-- Filter -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status:</label>
                <select x-model="sortStatus" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white">
                    <option value="">🔄 Semua</option>
                    <option value="Belum Diproses">⏳ Belum Diproses</option>
                    <option value="Diterima">📥 Diterima</option>
                    <option value="Diproses">⚙️ Diproses</option>
                    <option value="Selesai">✅ Selesai</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Grup:</label>
                <select x-model="sortGrup" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white">
                    <option value="">🔄 Semua</option>
                    <option value="Tribun">Tribun</option>
                    <option value="Kompas">Kompas</option>
                    <option value="Grid">Grid</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teknisi:</label>
                <select x-model="sortTeknisi" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white">
                    <option value="">🔄 Semua</option>
                    @foreach($tickets->pluck('admin.teknisi')->unique()->filter()->values() as $teknisi)
                        <option value="{{ $teknisi }}">{{ $teknisi }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Search -->
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">🔍 Pencarian Umum:</label>
            <input x-model="searchAll" type="text" class="w-full border-gray-300 rounded-md shadow-sm p-2" placeholder="Cari nama, barang, atau keluhan...">
        </div>

        <!-- Table -->
        <div class="overflow-x-auto max-h-[600px]">
            <table class="min-w-full border-collapse rounded-lg shadow-md overflow-hidden">
                <thead class="bg-blue-600 text-white sticky top-0 z-10">
                    <tr>
                        <th class="py-3 px-4 text-left">ID Tiket</th>
                        <th class="py-3 px-4 text-left">Nama</th>
                        <th class="py-3 px-4 text-left">Barang</th>
                        <th class="py-3 px-4 text-left">Tanggal</th>
                        <th class="py-3 px-4 text-left">Keluhan</th>
                        <th class="py-3 px-4 text-left">Teknisi</th>
                        <th class="py-3 px-4 text-left">Grup</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <template x-for="ticket in paginatedTickets" :key="ticket.id">
                        <tr class="hover:bg-gray-100 cursor-pointer" :onclick="`window.location='/detaillaporan/${ticket.id}'`">
                            <td class="py-3 px-4" x-text="ticket.id"></td>
                            <td class="py-3 px-4" x-text="ticket.nama"></td>
                            <td class="py-3 px-4" x-text="capitalizeWords(ticket.barang)"></td>
                            <td class="py-3 px-4" x-text="ticket.tanggal"></td>
                            <td class="py-3 px-4 relative group">
                                <span class="cursor-help"
                                      :title="capitalizeWords(ticket.kendala)"
                                      x-text="ticket.kendala.split(' ').length > 2 
                                              ? capitalizeWords(ticket.kendala.split(' ').slice(0, 2).join(' ')) + '...' 
                                              : capitalizeWords(ticket.kendala)">
                                </span>
                            </td>
                            <td class="py-3 px-4" x-text="ticket.admin?.teknisi || '-'"></td>
                            <td class="py-3 px-4" x-text="ticket.grup || '-'"></td>
                            <td class="py-3 px-4">
                                <div class="flex justify-center items-center">
                                    <span class="px-4 py-2 rounded-full text-white text-sm font-semibold whitespace-nowrap"
                                          :class="{
                                              'bg-green-500': ticket.status === 'Selesai',
                                              'bg-yellow-500': ticket.status === 'Diproses',
                                              'bg-blue-500': ticket.status === 'Diterima',
                                              'bg-gray-500': ticket.status === 'Belum Diproses' || !ticket.status
                                          }"
                                          x-text="ticket.status || 'Belum Diproses'">
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-between items-center">
            <button @click="prevPage" :disabled="currentPage === 1" class="px-4 py-2 bg-gray-300 rounded disabled:opacity-50">← Prev</button>
            <div>Halaman <span x-text="currentPage"></span> dari <span x-text="totalPages"></span></div>
            <button @click="nextPage" :disabled="currentPage === totalPages" class="px-4 py-2 bg-gray-300 rounded disabled:opacity-50">Next →</button>
        </div>
    </div>
</div>

<script>
function ticketDashboard() {
    return {
        tickets: [], 
        sortStatus: '',
        sortGrup: '',
        sortTeknisi: '',
        searchAll: '',
        currentPage: 1,
        perPage: 10,

        get filteredTickets() {
            return this.tickets.filter(ticket => {
                const nama = ticket.nama?.toLowerCase() || '';
                const barang = ticket.barang?.toLowerCase() || '';
                const kendala = ticket.kendala?.toLowerCase() || '';
                const teknisi = ticket.admin?.teknisi || '-';
                const grup = ticket.grup || '-';
                const status = ticket.status || 'Belum Diproses';
                const query = this.searchAll.toLowerCase();

                return (!this.sortStatus || this.sortStatus === status)
                    && (!this.sortGrup || this.sortGrup === grup)
                    && (!this.sortTeknisi || this.sortTeknisi === teknisi)
                    && (query === '' || nama.includes(query) || barang.includes(query) || kendala.includes(query));
            });
        },

        get totalPages() {
            return Math.ceil(this.filteredTickets.length / this.perPage) || 1;
        },

        get paginatedTickets() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredTickets.slice(start, start + this.perPage);
        },

        nextPage() {
            if (this.currentPage < this.totalPages) this.currentPage++;
        },

        prevPage() {
            if (this.currentPage > 1) this.currentPage--;
        },

        fetchTickets() {
            fetch("{{ url('/dashboard/tickets/json') }}")
                .then(res => res.json())
                .then(data => {
                    this.tickets = data;
                    this.currentPage = 1;
                });
        },

        init() {
            this.fetchTickets();
            setInterval(() => this.fetchTickets(), 60000);
        },

        capitalizeWords(text) {
            if (!text) return '';
            return text.replace(/\b\w/g, char => char.toUpperCase());
        }
    };
}
</script>
@endsection
