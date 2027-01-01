<x-header>

    <h1>Character INDIVIDUAL SHOW page!</h1>

    <article>
        <div class="identifiers">
            <div class="availability">
                <p>Availability: {{$character["availability"]}}</p>
            </div>
            <div class="characterName">
                <h3>Character Name: {{$character["characterName"]}}</h3>
            </div>
            <div class="eidolonName">
                <h3>Eidolon: {{$character["eidolonName"]}}</h3>
            </div>
        </div>
        <div class="titleLevelRange">
            <div class="playbookTitle">
                <h4>Playbook: {{$character["playbook"]}}</h4>
            </div>
            <div class="level">
                <h4>Level: {{$character["level"]}}</h4>
            </div>
            <div class="range">
                <h4>Range: {{$playbook["range"]}}</h4>
            </div>
        </div>
        <div class="powerPhrase">
            @if($character["playbook"] != "Wildcard")
                @php
                    $playbook["phrase"] = preg_split("/_[123]_/", $playbook["phrase"]);
                    $i = 0;
                @endphp
                @foreach($character["blanks"] as $blank)
                    <span class="phraseSection">{{$playbook["phrase"][$i]}}</span>
                    <span class="phraseSection phraseInput">{{$blank}}</span>
                    @php($i++)
                @endforeach
                <span class="phraseSection">{{array_last($playbook["phrase"])}}</span>
            @else
                <span class="phraseSection">{{$playbook["phrase"][$i]}}</span>
            @endif
        </div>
        <div class="creationQuestions">
            <div class="creationQuestion">
                <h4>{{$playbook["atCreation"]}}</h4>
                <p>{{$character["creationQuestion"]}}</p>
            </div>
            <div class="classFeats">
                @if($character["classFeats"][0] != "")
                    @php($playbook["classFeats"] = explode("--", $playbook["classFeats"]))
                    @php($j = 0)
                    @foreach($character["classFeats"] as $feat)
                        <h4 class="classFeatTitle">{{$playbook["classFeats"][$j]}}</h4>
                        <p class="classFeatResponse">{{$feat}}</p>
                        @php($j++)
                    @endforeach
                @endif
            </div>
        </div>
        <div class="resDis">
            <div class="resonant">
                <h4>{{$character["resonantCard"]}}</h4>
                <p>{{$playbook["resonant"]}}</p>
            </div>
            <div class="dissonant">
                <h4>{{$character["dissonantCard"]}}</h4>
                <p>{{$playbook["dissonant"]}}</p>
            </div>
        </div>
        <div class="stats">
            <span>POW: {{$character["pow"]}}</span>
            <span>ELE: {{$character["ele"]}}</span>
            <span>GEN: {{$character["gen"]}}</span>
            <span>GLAM: {{$character["glam"]}}</span>
            <span>BIZ: {{$character["biz"]}}</span>
        </div>
        <div class="startMoves">
            @foreach($playbook["startMoves"] as $move)
                <div id="move{{$move[0]}}">
                    <h4>{{$move[1]}}</h4>
                    <p>{{$move[2]}}</p>
                    <p>{{$move[3]}}</p>
                </div>
            @endforeach
        </div>
        <div class="advancedMoves">
            <div class="chosenAdvanced" id="chosenAdvanced">
                @foreach($character["chosenAdvanced"] as $chosen)
                    @foreach($playbook["advMoves"] as $move)
                        @if($chosen === $move[1])
                            <div id="move{{$move[0]}}">
                                <h4>{{$move[1]}}</h4>
                                <p>{{$move[2]}}</p>
                                <p>{{$move[3]}}</p>
                            </div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
        <div class="masterMoves">
            <div class="chosenMaster" id="chosenMaster">
                @foreach($character["chosenMaster"] as $chosen)
                    @foreach($playbook["masterMoves"] as $move)
                        @if($chosen === $move[1])
                            <div id="move{{$move[0]}}">
                                <h4>{{$move[1]}}</h4>
                                <p>{{$move[2]}}</p>
                                <p>{{$move[3]}}</p>
                            </div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        </div>
        <div class="characterBio">
            <p>{{$character["characterBio"]}}</p>
        </div>

        <x-nav-link class="navButton" href="/characters/{{$character['id']}}/edit">Edit this Character.</x-nav-link>
    </article>

    @push('scripts')
        @vite('resources/js/charShowFormatting.js')
    @endpush
</x-header>


