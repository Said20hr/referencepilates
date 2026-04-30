
 @if ($paginator->hasPages())
<ul class="flex justify-center xl:my-12 lg:my-12 my-6 space-x-2 text-base font-semibold items-center">
    <!-- prev -->
    @if ($paginator->onFirstPage())
    <li class="link bg-gray-200">«</li>
    @else
    <li class="link" wire:click="previousPage">«</li>
    @endif
    <!-- prev end -->

    <!-- numbers -->
    @foreach ($elements as $element)
    <div class="flex">
        @if (is_array($element))
        @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
        <li class="link bg-purple-600 text-white font-bold" wire:click="gotoPage({{$page}})">{{$page}}</li>
        @else
        <li class="link" wire:click="gotoPage({{$page}})">{{$page}}</li>
        @endif
        @endforeach
        @endif
    </div>
    @endforeach
    <!-- end numbers -->


    <!-- next  -->
    @if ($paginator->hasMorePages())
    <li class="link" wire:click="nextPage">»</li>
    @else
    <li class="link bg-gray-200">»</li>
    @endif
    <!-- next end -->


     <!-- Pagination -->
                    <!-- <div class="flex justify-center mt-9 space-x-2 text-base font-semibold text-gray-400 items-center">
                        <a href="#" class="py-1 px-2 rounded text-purple-700"><span class="font-black"> < </span></a>
                        <a href="#" class="py-1 px-2 rounded"> 1</a>
                        <a href="#" class="py-1 px-2 rounded"> 2</a>
                        <a href="#" class="py-1 px-2 rounded bg-purple-700 text-white"> 3</a>
                        <a href="#" class="py-1 px-2 rounded"> 4</a>
                        <a href="#" class="py-1 px-2 rounded"> 5</a>
                        <a href="#" class="py-1 px-2 rounded"> 6</a>
                        <a href="#" class="py-1 px-2 rounded text-purple-700"><span class="font-black"> > </span></a>
                    </div> -->
</ul>
@endif
