<!DOCTYPE>
<html lang="de">

<head>
    <meta char="utf-8">
    @vite(['resources/js/feed.ts', 'resources/css/app.css', 'resources/css/feedingPlan.css'])

    <title> Feeding Plan</title>
</head>
<nav>
    <ul>
        <li><a href="/create">Back</a></li>
    </ul>
</nav>

<body>
    
<
<form id="week" method="POST" action={{route('feeding.store')}}>
    @csrf
    <select name="hundeOhneFutterplan" id="hundeOhneFutterplan">
        @foreach ($datenFeed as $dog)
        <option value="{{$dog->id}}">{{$dog->name}}</option>
        @endforeach
    </select>

    <table id="weekTable">
        <thead>
            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <th>{{ $tag }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <select required name="tage[{{ $i + 1 }}][flesh]">
                            <option value="" disabled selected  >Meat in g</option>
                            @foreach ($flesh as $fleshes)
                            <option value="{{$fleshes->id}}">{{$fleshes->name}}</option>
                            @endforeach
                           
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $i + 1 }}][flesh_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <select required name="tage[{{ $i + 1 }}][bones]">
                            <option value="" disabled selected >Bones in g</option>
                            @foreach($bones as $bone)
                            <option value="{{$bone->id}}">{{$bone->name}}</option>
                            @endforeach
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $i + 1 }}][bones_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <select required name="tage[{{ $i + 1 }}][offal]">
                            <option value="" disabled selected >Offal in g</option>
                            @foreach($offal as $offals)
                            <option value="{{$offals->id}}">{{$offals->name}}</option>
                            @endforeach
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $i + 1 }}][offal_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $i + 1 }}][fat_q]"
                               class="in-number"
                               required
                               placeholder="Fat in g" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $i => $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $i + 1 }}][vegetables_q]"
                               class="in-number"
                               required
                               placeholder="Vegetables in g" />
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>
    <button type="submit">Senden</button>
</form>


</body>

</html>
