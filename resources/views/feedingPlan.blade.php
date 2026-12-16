<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/js/feed.js', 'resources/css/app.css', 'resources/css/feedingPlan.css'])

    <title>Feeding Plan</title>
</head>

<body>
    <main class="page">
        <header class="page-header">
            <a class="back-link" href="/create">&larr; Back to dogs</a>
            <h1>Create feeding plan</h1>
            <p class="subtitle">Plan one week of meals. The shopping list is calculated for four weeks.</p>
        </header>

        <form id="week" class="plan" method="POST" action="{{ route('feeding.store') }}">
            @csrf

            <section class="card dog-picker">
                <label for="dog_id">Dog</label>
                <select name="dog_id" id="dog_id" required>
                    @forelse ($eligibleDogs as $dog)
                        <option value="{{ $dog->id }}">{{ $dog->name }}</option>
                    @empty
                        <option value="" disabled selected>Every dog already has a plan</option>
                    @endforelse
                </select>
                <p class="hint">Only dogs without a feeding plan are listed.</p>
            </section>

            <section class="card week">
                <div class="table-scroll">
                    <table id="weekTable">
                        <thead>
                            <tr>
                                <th class="row-label"></th>
                                @foreach (config('settings.days') as $day)
                                    <th>{{ $day }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            {{-- Rows with an ingredient and a quantity --}}
                            @foreach ([
                                'flesh' => ['Meat', $flesh],
                                'bones' => ['Bones', $bones],
                                'offal' => ['Offal', $offal],
                            ] as $key => [$label, $options])
                                <tr>
                                    <th class="row-label" scope="row">{{ $label }}</th>
                                    @foreach (config('settings.days') as $i => $day)
                                        <td>
                                            <div class="cell">
                                                <select required name="days[{{ $i + 1 }}][{{ $key }}]"
                                                    aria-label="{{ $label }} {{ $day }}">
                                                    <option value="" disabled selected>Choose&hellip;</option>
                                                    @foreach ($options as $option)
                                                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                                                    @endforeach
                                                </select>
                                                <label class="qty">
                                                    <input type="number" min="0" required
                                                        name="days[{{ $i + 1 }}][{{ $key }}_q]"
                                                        aria-label="{{ $label }} {{ $day }} in g">
                                                    <span>g</span>
                                                </label>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach

                            {{-- Rows with a quantity only --}}
                            @foreach (['fat' => 'Fat', 'vegetables' => 'Vegetables'] as $key => $label)
                                <tr>
                                    <th class="row-label" scope="row">{{ $label }}</th>
                                    @foreach (config('settings.days') as $i => $day)
                                        <td>
                                            <label class="qty">
                                                <input type="number" min="0" required
                                                    name="days[{{ $i + 1 }}][{{ $key }}_q]"
                                                    aria-label="{{ $label }} {{ $day }} in g">
                                                <span>g</span>
                                            </label>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="actions">
                <button class="button-primary" type="submit" @disabled($eligibleDogs->isEmpty())>Save plan</button>
            </div>
        </form>
    </main>
</body>

</html>
