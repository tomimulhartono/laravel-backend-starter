<a class="inline-block px-2 py-1 m-1 text-white transition duration-500 bg-blue-700 border border-blue-700 rounded-md select-none ease hover:bg-blue-800 focus:outline-none focus:shadow-outline"
    href="{{ route('dashboard.subscription.show', $item->id) }}">
    Show
</a>
<a class="inline-block px-2 py-1 m-1 text-white transition duration-500 bg-gray-700 border border-gray-700 rounded-md select-none ease hover:bg-gray-800 focus:outline-none focus:shadow-outline"
    href="{{ route('dashboard.subscription.edit', $item->id) }}">
    Edit
</a>
