<x-header>
    <h1>Playbooks INDEX page!</h1>

    @foreach($playbooks as $playbook)
        {{$playbook[0]}}<br>
        {{$playbook[1]}}<br>
        {{$playbook[2]}}<br>
        <x-nav-link href="/playbooks/{{$playbook[0]}}">{{$playbook[0]}}</x-nav-link><br>
    @endforeach

</x-header>
