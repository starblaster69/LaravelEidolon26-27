<x-header>
    <h1>Character EDIT form</h1>

    <article>
        <form id="updaterForm">
            @csrf
            <div class="identifiers">
                <div class="availability">
                    <label for="availability">Availability:</label>
                    <select name="availability" id="availability">
                        @switch($character["availability"])
                            @case("public")
                                <option value="public" selected>Public</option>
                                <option value="hidden">Hidden</option>
                                <option value="private">Private</option>
                                @break
                            @case("hidden")
                                <option value="public" >Public</option>
                                <option value="hidden" selected>Hidden</option>
                                <option value="private">Private</option>
                                @break
                            @case("private")
                                <option value="public">Public</option>
                                <option value="hidden">Hidden</option>
                                <option value="private" selected>Private</option>
                                @break
                        @endswitch
                    </select>
                </div>
                <div class="characterId">
                    <input type="hidden" id="characterId" name="characterId" value="{{$character["id"]}}">
                </div>
                <div class="characterName">
                    <Label for="characterName">Character Name:</Label>
                    <input type="text" id="characterName" name="characterName" value="{{$character["characterName"]}}">
                </div>
                <div class="eidolonName">
                    <Label for="eidolonName">Eidolon Name:</Label>
                    <input type="text" id="eidolonName" name="eidolonName" value="{{$character["eidolonName"]}}">
                </div>
            </div>
            <div class="titleLevelRange">
                <div class="playbookTitle">
                    <h4>Playbook: {{$character["playbook"]}}</h4>
                </div>
                <div class="level">
                    <label for="level">Level:</label>
                    <input type="number" id="level" name="level" min="1" maxlength="2" value="{{$character["level"]}}">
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
                        <label class="phraseSection" for="blank{{$i}}">{{$playbook["phrase"][$i]}}</label>
                        <input type="text" id="blank{{$i}}" name="blank{{$i}}" class="phraseSection phraseInput" value="{{$blank}}">
                        @php($i++)
                    @endforeach
                    <span class="phraseSection">{{array_last($playbook["phrase"])}}</span>
                @else
                    <span class="phraseSection">{{$playbook["phrase"][0]}}</span>
                @endif
            </div>
            <div class="creationQuestions">
                <div class="creationQuestion">
                    <label for="creationQuestion">At Creation:
                    <p>{{$playbook["atCreation"]}}</p></label>
                    <input type="text" id="creationQuestion" name="creationQuestion" value="{{$character["creationQuestion"]}}">
                </div>
                <div class="classFeats">
                    @if($character["classFeats"][0] != "")
                        @php($playbook["classFeats"] = explode("--", $playbook["classFeats"]))
                        @php($j = 0)
                        @foreach($character["classFeats"] as $feat)
                            <label class="classFeatTitle" for="feat{{$j}}">{{$playbook["classFeats"][$j]}}</label>
                            <input type="text" class="classFeatResponse" id="feat{{$j}}" name="feat{{$j}}" value="{{$feat}}">
                            @php($j++)
                        @endforeach
                    @endif
                </div>
            </div>
            <div class="resDis" id="resDisContainer">
                <div class="resonant" id="resContainer">
                    <label for="resonant">Resonant Card:
                        <p>{{$playbook["resonant"]}}</p>
                    </label>
                    <p id="resonantCard">{{$character["resonantCard"]}}</p>
                    <select name="resonant" id="resonant">
                        <option value="The Fool" id="The Fool R">0 - The Fool</option>
                        <option value="The High Priestess" id="The High Priestess R">2 - The High Priestess</option>
                        <option value="The Empress" id="The Empress R">3 - The Empress</option>
                        <option value="The Emperor" id="The Emperor R">4 - The Emperor</option>
                        <option value="The Hierophant" id="The Hierophant R">5 - The Hierophant</option>
                        <option value="The Lovers" id="The Lovers R">6 - The Lovers</option>
                        <option value="The Chariot" id="The Chariot R">7 - The Chariot</option>
                        <option value="Justice" id="Justice R">8 - Justice</option>
                        <option value="The Hermit" id="The Hermit R">9 - The Hermit</option>
                        <option value="The Wheel of Fortune" id="The Wheel of Fortune R">10 - The Wheel of Fortune</option>
                        <option value="Death" id="Death R">13 - Death</option>
                        <option value="Temperance" id="Temperance R">14 - Temperance</option>
                    </select>
                </div>
                <div class="dissonant" id="disContainer">
                    <label for="dissonant">Dissonant Card:
                        <p>{{$playbook["dissonant"]}}</p>
                    </label>
                    <p id="dissonantCard">{{$character["dissonantCard"]}}</p>
                    <select name="dissonant" id="dissonant">
                        <option value="The Fool" id="The Fool D">0 - The Fool</option>
                        <option value="The High Priestess" id="The High Priestess D">2 - The High Priestess</option>
                        <option value="The Empress" id="The Empress D">3 - The Empress</option>
                        <option value="The Emperor" id="The Emperor D">4 - The Emperor</option>
                        <option value="The Hierophant" id="The Hierophant D">5 - The Hierophant</option>
                        <option value="The Lovers" id="The Lovers D">6 - The Lovers</option>
                        <option value="The Chariot" id="The Chariot D">7 - The Chariot</option>
                        <option value="Justice" id="Justice D">8 - Justice</option>
                        <option value="The Hermit" id="The Hermit D">9 - The Hermit</option>
                        <option value="The Wheel of Fortune" id="The Wheel of Fortune D">10 - The Wheel of Fortune</option>
                        <option value="Death" id="Death D">13 - Death</option>
                        <option value="Temperance" id="Temperance D">14 - Temperance</option>
                    </select>
                </div>
            </div>
            <div class="statsContainer" id="statsContainer">
                <div class="statsPow">
                    <label for="pow">POW:</label>
                    <select name="pow" id="pow">
                        <option value="{{$character["pow"]}}">Current: {{$character["pow"]}}</option>
                        <option value="{{$playbook["pow"]}}">Default: {{$playbook["pow"]}}</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="statsEle">
                    <label for="ele">ELE:</label>
                    <select name="ele" id="ele">
                        <option value="{{$character["ele"]}}">Current: {{$character["ele"]}}</option>
                        <option value="{{$playbook["ele"]}}">Default: {{$playbook["ele"]}}</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="statsGen">
                    <label for="gen">GEN:</label>
                    <select name="gen" id="gen">
                        <option value="{{$character["gen"]}}">Current: {{$character["gen"]}}</option>
                        <option value="{{$playbook["gen"]}}">Default: {{$playbook["gen"]}}</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="statsGlam">
                    <label for="glam">GLAM:</label>
                    <select name="glam" id="glam">
                        <option value="{{$character["glam"]}}">Current: {{$character["glam"]}}</option>
                        <option value="{{$playbook["glam"]}}">Default: {{$playbook["glam"]}}</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="statsBiz">
                    <label for="biz">BIZ:</label>
                    <select name="biz" id="biz">
                        <option value="{{$character["biz"]}}">Current: {{$character["biz"]}}</option>
                        <option value="{{$playbook["biz"]}}">Default: {{$playbook["biz"]}}</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="1">1</option>
                    </select>
                </div>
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
                    @php($k = 0)
                    @foreach($playbook["advMoves"] as $move)
                        @foreach($character["chosenAdvanced"] as $chosen)
                            @if($chosen === $move[1])
                                <input type="checkbox" id="advMove{{$move[0]}}" name="advMove{{$k}}" value="{{$move[1]}}" checked>
                            @else
                                <input type="checkbox" id="advMove{{$move[0]}}" name="advMove{{$k}}" value="{{$move[1]}}" >
                            @endif
                                <label for="{{$move[1]}}">
                                    <div>
                                        <h4>{{$move[1]}}</h4>
                                        <p>{{$move[2]}}</p>
                                        <p>{{$move[3]}}</p>
                                    </div>
                                </label>
                        @endforeach
                        @php($k++)
                    @endforeach
                </div>
            </div>
            <div class="masterMoves">
                <div class="chosenMaster" id="chosenMaster">
                    @php($l = 0)
                    @foreach($playbook["masterMoves"] as $move)
                        @foreach($character["chosenMaster"] as $chosen)
                            @if($chosen === $move[1])
                                <input type="checkbox" id="masterMove{{$move[0]}}" name="masterMove{{$l}}" value="{{$move[1]}}" checked>
                            @else
                                <input type="checkbox" id="masterMove{{$move[0]}}" name="masterMove{{$l}}" value="{{$move[1]}}" >
                            @endif
                            <label for="{{$move[1]}}">
                                <div>
                                    <h4>{{$move[1]}}</h4>
                                    <p>{{$move[2]}}</p>
                                    <p>{{$move[3]}}</p>
                                </div>
                            </label>
                        @endforeach
                        @php($l++)
                    @endforeach
                </div>
            </div>
            <div class="characterBio">
                <label for="characterBio">Character Bio:</label>
                <textarea id="characterBio" name="characterBio" form="updaterForm" placeholder="Write anything you want about your character!">{{$character["characterBio"]}}</textarea>
            </div>
            <div class="submitContainer">
                <button class="playbookSelect navButton" type="submit" form="updaterForm" formmethod="post" formaction="/characters/update" >Update Character.</button>
            </div>
        </form>
        <div class="submitContainer">
            <button type="submit" id="deleteItem" name="deleteButton" class="playbookSelect navButton btn-danger">Delete Character.</button>
        </div>
    </article>

    @push('scripts')
        @vite('resources/js/charEditFormatting.js')
    @endpush
</x-header>
