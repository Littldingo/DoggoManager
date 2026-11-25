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
    

<form id="week" method="POST" action={{route('feeding.store')}}>
    @csrf

    <table id="weekTable">
        <thead>
            <tr>
                @foreach (config('settings.tage') as $tag)
                    <th>{{ $tag }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <select name="tage[{{ $tag }}][flesh]">
                            <option>Meat in g</option>
                            <option value="pute">Pute</option>
                            <option value="lamm">Lamm</option>
                            <option value="rind">Rind</option>
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $tag }}][flesh_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <select name="tage[{{ $tag }}][bones]">
                            <option>Bones in g</option>
                            <option value="huehnerkarkasse">Hühnerkarkasse</option>
                            <option value="lammknochenbrei">Lammknochenbrei</option>
                            <option value="kalbsbrustbein">Kalbsbrustbein</option>
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $tag }}][bones_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <select name="tage[{{ $tag }}][offal]">
                            <option>Offal in g</option>
                            <option value="herz">Herz</option>
                            <option value="niere">Niere</option>
                            <option value="milz">Milz</option>
                            <option value="leber">Leber</option>
                        </select>
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $tag }}][offal_q]"
                               class="in-number"
                               required
                               placeholder="" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $tag }}][fat]"
                               class="in-number"
                               required
                               placeholder="Fat in g" />
                    </td>
                @endforeach
            </tr>

            <tr>
                @foreach (config('settings.tage') as $tag)
                    <td>
                        <input type="number"
                               name="tage[{{ $tag }}][vegetables]"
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
