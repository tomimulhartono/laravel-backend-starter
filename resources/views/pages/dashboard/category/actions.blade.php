<a class="inline-block px-2 py-1 m-1 text-white transition duration-500 bg-gray-700 border border-gray-700 rounded-md select-none ease hover:bg-gray-800 focus:outline-none focus:shadow-outline"
    href="{{ route('dashboard.category.edit', $item->id) }}">
    Edit
</a>
<form class="inline-block" action="{{ route('dashboard.category.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
    @csrf
    @method('DELETE')
    <button class="px-2 py-1 m-2 text-white transition duration-500 bg-red-500 border border-red-500 rounded-md select-none ease hover:bg-red-600 focus:outline-none focus:shadow-outline">
        Hapus
    </button>
</form>
