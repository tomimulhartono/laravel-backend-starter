<form class="inline-block" action="{{ route('dashboard.gallery.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus gambar ini?')">
    @csrf
    @method('DELETE')
    <button class="px-2 py-1 m-2 text-white transition duration-500 bg-red-500 border border-red-500 rounded-md select-none ease hover:bg-red-600 focus:outline-none focus:shadow-outline">
        Hapus
    </button>
</form>
