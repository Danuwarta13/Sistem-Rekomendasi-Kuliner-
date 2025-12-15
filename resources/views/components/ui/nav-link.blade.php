{{-- {{ dd($active) }} --}}
<a {{ $attributes }} class=" {{ $active ? 'text-sky-500' : 'text-gray-800  hover:text-sky-500' }} flex items-center rounded-md  px-3 py-2 text-sm font-medium font-inter " aria-current="{{ $active ? 'page' : false }}">{{ $slot }}</a>
