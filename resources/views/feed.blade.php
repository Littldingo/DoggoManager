<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/js/app.js', 'resources/css/app.css', 'resources/css/feed.css'])
    <title>Dog feeding</title>
</head>

<body>
    @php
        // Display amounts of 1,000 g or more in kilograms.
        $formatAmount = fn ($g) => $g >= 1000
            ? number_format($g / 1000, 1) . ' kg'
            : (int) $g . ' g';

        $today = \Carbon\Carbon::today()->englishDayOfWeek;
        $week = intdiv($cycleDay - 1, 7) + 1;
    @endphp

    <main class="page">
        <header class="page-header">
            <a class="back-link" href="/create">&larr; Back to dogs</a>
            <h1>Feeding plan for {{ $feedingDays->first()->dog_name }}</h1>
            <p class="subtitle">Day {{ $cycleDay }} of the 28-day cycle &middot; week {{ $week }} of 4</p>
        </header>

        <div class="feed-layout">
            {{-- ------------------------------------------------ Weekly plan --}}
            <section class="card plan">
                <h2 class="card-title">Weekly plan</h2>
                <div class="table-scroll">
                    <table id="feeding_table">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Meat</th>
                                <th>Bones</th>
                                <th>Offal</th>
                                <th class="num">Vegetables</th>
                                <th class="num">Fat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($feedingDays as $feed)
                                <tr @class(['today' => $feed->day_name === $today])>
                                    <th scope="row">
                                        {{ $feed->day_name }}
                                        @if ($feed->day_name === $today)
                                            <span class="today-badge">Today</span>
                                        @endif
                                    </th>
                                    <td>
                                        <span class="food">{{ $feed->meat_name }}</span>
                                        <span class="amount">{{ $feed->flesh_q }} g</span>
                                    </td>
                                    <td>
                                        <span class="food">{{ $feed->bone_name }}</span>
                                        <span class="amount">{{ $feed->bones_q }} g</span>
                                    </td>
                                    <td>
                                        <span class="food">{{ $feed->offal_name }}</span>
                                        <span class="amount">{{ $feed->offal_q }} g</span>
                                    </td>
                                    <td class="num">{{ $feed->vegetables_q }} g</td>
                                    <td class="num">{{ $feed->fat_q }} g</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- ------------------------------------------------ Order list --}}
            <aside class="card order" id="collectionTables">
                <h2 class="card-title">Order list</h2>
                <p class="order-hint">Amounts for 4 weeks</p>

                @foreach (['Meat' => $meatTotals, 'Bones' => $bones, 'Offal' => $offal] as $label => $items)
                    <h3>{{ $label }}</h3>
                    <dl class="order-list">
                        @foreach ($items as $item)
                            <div>
                                <dt>{{ $item->name }}</dt>
                                <dd>{{ $formatAmount($item->total) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endforeach

                <h3>Other</h3>
                <dl class="order-list">
                    <div>
                        <dt>Vegetables</dt>
                        <dd>{{ $formatAmount($vegetables) }}</dd>
                    </div>
                    <div>
                        <dt>Fat</dt>
                        <dd>{{ $formatAmount($fat) }}</dd>
                    </div>
                </dl>

                <a class="button-primary order-button" href="https://ellisbarferie.de/shop/" target="_blank"
                    rel="noopener">Order now &nearr;</a>
            </aside>
        </div>
    </main>

    <script>
        const cycleDay = @json($cycleDay);
        const feedingDays = @json($feedingDays);
    </script>
</body>

</html>
