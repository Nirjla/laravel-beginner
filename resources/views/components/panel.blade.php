@props(['heading' => null])
<div
{{$attributes(['class'=>'p-5  border border-gray-200 rounded-xl'])}}>
@if ($heading)
<h1 class='text-center font-bold text-xl'>{{$heading}}</h1>
@endif
      {{$slot}}
</div>
