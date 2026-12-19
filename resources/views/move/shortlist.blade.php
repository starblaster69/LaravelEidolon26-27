<x-header>
    <h1>Moves SHORTLIST page!</h1>

    @foreach($moves as $move)
        {{$move[1]}}<br>
        {{$move[2]}}<br>
        {{$move[3]}}<br>
        {{$move[4]}}<br>
        {{$move[5]}}<br>

        @if($move[5])
            <x-nav-link href="/moves/{{$move[5]}}/{{$move[0]}}">{{$move[1]}}</x-nav-link><br>
        @else
            @if($move[4] == 0)
                <x-nav-link href="/moves/basic/{{$move[0]}}">{{$move[1]}}</x-nav-link><br>
            @else
                <x-nav-link href="/moves/downtime/{{$move[0]}}">{{$move[1]}}</x-nav-link><br>
            @endif
        @endif
        <br>
        <br>

    @endforeach

</x-header>
