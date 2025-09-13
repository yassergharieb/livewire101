@php
  $data =  ['test' , "zoo" , "foo"];
  $key =  rand(10 , 1000);
@endphp

<div>



{{--        <div>--}}
{{--            --}}{{--    {{$key}}--}}
{{--            --}}{{--<button wire:click="$refresh"> refresh  </button>--}}
{{--            --}}{{--    <button wire:click="sayHello"> sayHello </button>--}}
{{--            <input type="text" wire:model.live="name">--}}
{{--            <button     wire:click="addName">ADD  NAME </button>--}}
{{--        </div>--}}




    <form wire:submit="addName">


    <input type="text" wire:model.live.debounce.200ms="name">
        <span> current todo :  {{$name}} </span>
        <button type="submit"> add  </button>
    </form>



    @foreach($names  as $name)
        *  {{$name}}
    @endforeach
</div>


