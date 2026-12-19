<x-header>
    <h1>Character CREATION form</h1>

    <nav class="playbookSelect navDropdown">
        <button class="playbookSelect navButton">Change Playbook</button>
        <div class="playbookSelect navDropdownContent">
            <x-nav-link href="/characters/new/Vanguard">Vanguard</x-nav-link>
            <x-nav-link href="/characters/new/Infiltrator">Infiltrator</x-nav-link>
            <x-nav-link href="/characters/new/Navigator">Navigator</x-nav-link>
            <x-nav-link href="/characters/new/Conductor">Conductor</x-nav-link>
            <x-nav-link href="/characters/new/Alchemist">Alchemist</x-nav-link>
            <x-nav-link href="/characters/new/Virtuoso">Virtuoso</x-nav-link>
            <x-nav-link href="/characters/new/Veteran">Veteran</x-nav-link>
            <x-nav-link href="/characters/new/Beast">Beast</x-nav-link>
            <x-nav-link href="/characters/new/Inhuman">Inhuman</x-nav-link>
            <x-nav-link href="/characters/new/Wildcard">Wildcard</x-nav-link>
        </div>
    </nav>
    <article>
        <section class="characterForm">
            <form method="POST" action="/characters/new">
                <div class="availability">
                    <label for="availability">Availability:</label>
                    <select name="availability" id="availability">
                        <option value="public">Public</option>
                        <option value="hidden">Hidden</option>
                        <option value="private">Private</option>
                    </select>
                </div>
                <div class="playbookTitle">
                    <h3>{{$name}}</h3>
                    <input type="hidden" id="playbook" name="playbook" value="{{$name}}}}">
                </div>
                <div class="characterName">
                    <Label for="characterName">Character Name:</Label>
                    <input type="text" id="characterName" name="characterName">
                </div>
                <div class="eidolonName">
                    <Label for="eidolonName">Eidolon Name:</Label>
                    <input type="text" id="eidolonName" name="eidolonName">
                </div>

{{--make THIS ONE dynamic based on which playbook is loaded. present the right number of blanks. and ideally placed correctly in the powerphrase--}}
                <div class="powerPhrase">
                    <h4>Power:</h4>
                    <p id="phraseRaw">{{$phrase}}</p>
                    <Label for="blank1">first part of the phrase</Label>
                    <input type="text" id="blank1" name="blank1">
                    <Label for="blank2">second part of the phrase</Label>
                    <input type="text" id="blank2" name="blank2">
                    <Label for="blank3">third part of the phrase</Label>
                    <input type="text" id="blank3" name="blank3">
                </div>
{{--divider comment--}}
                <div class="range">
                    <h4>Range: {{$range}}</h4>
                </div>

                <div class="creationQuestion">
                    <label for="creationQuestion">At Creation:</label>
                    <p>{{$atCreation}}</p>
                    <input type="text" id="creationQuestion" name="creationQuestion">
                </div>

{{--this is gonna take some similar work to split apart and then patch back together as PowerPhrase--}}
                <div class="classFeats">
                    <label for="classFeats">{{$classFeats}}</label>
                    <input type="text" id="classFeats" name="classFeats">
                </div>
{{--divider comment--}}

                <div class="level">
                    <label for="level">Level:</label>
                    <input type="number" id="level" name="level" min="1" maxlength="2" value="1">
                </div>

{{--put an event listener on this that disables options from other dropdowns if selected already in another--}}
                <div class="stats">
                    <div class="statsPow">
                        <label for="pow">POW:</label>
                        <select name="pow" id="pow">
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="statsEle">
                        <label for="ele">ELE:</label>
                        <select name="ele" id="ele">
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="statsGen">
                        <label for="gen">GEN:</label>
                        <select name="gen" id="gen">
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="statsGlam">
                        <label for="glam">GLAM:</label>
                        <select name="glam" id="glam">
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                    <div class="statsBiz">
                        <label for="biz">BIZ:</label>
                        <select name="biz" id="biz">
                            <option value="3">3</option>
                            <option value="2">2</option>
                            <option value="2">2</option>
                            <option value="1">1</option>
                        </select>
                    </div>
                </div>
{{--divider comment--}}

{{--same as above: exclude tarot option picked in one in the other--}}
                <div class="resDis">
                    <div class="resonant">
                        <label for="resonant">Resonant Card:
                            <p>{{$resonant}}</p>
                        </label>
                        <select name="resonant" id="resonant">
                            <option value="The Fool">0 - The Fool</option>
                            <option value="The High Priestess">2 - The High Priestess</option>
                            <option value="The Empress">3 - The Empress</option>
                            <option value="The Emperor">4 - The Emperor</option>
                            <option value="The Hierophant">5 - The Hierophant</option>
                            <option value="The Lovers">6 - The Lovers</option>
                            <option value="The Chariot">7 - The Chariot</option>
                            <option value="Justice">8 - Justice</option>
                            <option value="The Hermit">9 - The Hermit</option>
                            <option value="The Wheel of Fortune">10 - The Wheel of Fortune</option>
                            <option value="Death">13 - Death</option>
                            <option value="Temperance">14 - Temperance</option>
                        </select>
                    </div>
                    <div class="dissonant">
                        <label for="dissonant">Dissonant Card:
                            <p>{{$dissonant}}</p>
                        </label>
                        <select name="dissonant" id="dissonant">
                            <option value="The Fool">0 - The Fool</option>
                            <option value="The High Priestess">2 - The High Priestess</option>
                            <option value="The Empress">3 - The Empress</option>
                            <option value="The Emperor">4 - The Emperor</option>
                            <option value="The Hierophant">5 - The Hierophant</option>
                            <option value="The Lovers">6 - The Lovers</option>
                            <option value="The Chariot">7 - The Chariot</option>
                            <option value="Justice">8 - Justice</option>
                            <option value="The Hermit">9 - The Hermit</option>
                            <option value="The Wheel of Fortune">10 - The Wheel of Fortune</option>
                            <option value="Death">13 - Death</option>
                            <option value="Temperance">14 - Temperance</option>
                        </select>
                    </div>
                </div>
{{--divider comment--}}

                <div class="starterMoves">
                    @foreach($startMoves as $move)
                        <div class="startMoveContainer">
                            <h5 class="moveName">{{$move[1]}}</h5>
                            <p class="moveDescription">{{$move[3]}}</p>
                        </div>
                    @endforeach
                </div>
                <div class="advancedMoves">
                    @foreach($advMoves as $move)
                        <div class="advMoveContainer">
                            <input type="radio" id="{{$move[0]}}" name="chosenAdvanced" value="{{$move[1]}}">
                            <label for="{{$move[0]}}">
                                <div class="advMoveLabel">
                                    <h5 class="moveName">{{$move[1]}}</h5>
                                    <p class="movePrerequisite">{{$move[2]}}</p>
                                    <p class="moveDescription">{{$move[3]}}</p>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </form>
            <aside class="playbookInfo">
                <div class="introAside">
                    {{$intro}}
                </div>
                <div class="aboutAside">
                    {{$about}}
                </div>
                <div class="examplesAside">
                    {{$examples}}
                </div>
            </aside>
        </section>
    </article>

    @push('scripts')
        @vite('resources/js/charFormFormatting.js')
    @endpush
</x-header>


