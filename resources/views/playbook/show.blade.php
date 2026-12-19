<x-header>
    <h1>Playbooks INDIVIDUAL SHOW page!</h1>

    {{$name}}<br>
    {{$phrase}}<br>
    {{$range}}<br>
    {{$intro}}<br>
    {{$atCreation}}<br>
    {{$classFeats}}<br>
    {{$pow}}
    / {{$ele}}
    / {{$gen}}
    / {{$glam}}
    / {{$biz}}<br>
    {{$resonant}}<br>
    {{$dissonant}}<br>

    @foreach($startMoves as $move)
        {{$move[0]}} <br>
        {{$move[1]}} <br>
        {{$move[2]}} <br>
        {{$move[3]}} <br>
    @endforeach
    <br><br>
    @foreach($advMoves as $move)
        {{$move[0]}} <br>
        {{$move[1]}} <br>
        {{$move[2]}} <br>
        {{$move[3]}} <br>
    @endforeach
    <br><br>
    @foreach($masterMoves as $move)
        {{$move[0]}} <br>
        {{$move[1]}} <br>
        {{$move[2]}} <br>
        {{$move[3]}} <br>
    @endforeach

    {{$about}}<br>
    {{$examples}}<br>


</x-header>
