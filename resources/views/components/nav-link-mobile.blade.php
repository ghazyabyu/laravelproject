 <a  {{ $attributes }} aria-curent="page"
        aria-current="page" class="{{ $active ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white' }} block rounded-md px-3 py-2 text-sm font-medium">
       {{$slot}}
</a>