@foreach($characters as $character)
    {{$character['id']}}
    {{$character['playbook']}}
    {{$character['characterName']}}
    {{$character['eidolonName']}}
    {{$character['blanks']}}
    {{$character['phrase']}}
    {{$character['level']}}
    {{$character['resonantCard']}}
    {{$character['dissonantCard']}}
@endforeach
