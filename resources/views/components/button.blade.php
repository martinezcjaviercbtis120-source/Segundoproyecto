<div> 
    <?php //Se recibe dos atributos los cuales son: $type y $slot, este ultimo es el texto que va dentro del boton ?>
    <!-- Con merge defino las valores predeterminados y lo concateno con los atributos que se reciben -->
    <button type="button" {{$attributes->merge(['class'=>'mb-3 btn btn-'.$type])}}>{{$slot}}</button>
    </button>
   
    {{$attributes}}
    {{$type}}
</div>