<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/js/app.js', 'resources/css/app.css', 'resources/css/create.css'])

    <title>Doggo-Manager</title>
</head>

<body>
    <main class="page">
        <header class="page-header">
            <h1>Your dogs</h1>
            <p class="subtitle">Add a new dog, or click a dog to edit it.</p>
            <a class="button-secondary header-action" href="/dogs/feedingPlan">Create feeding plan</a>
        </header>

        <div class="layout">
            {{-- ------------------------------------------------ Form --}}
            <form id="dogform" class="card dog-form" method="POST" action="/dogs" enctype="multipart/form-data">
                @csrf
                <input type="number" name="id" id="id" hidden>

                {{-- CSS changes the heading when app.js switches the form action to /dogs/update. --}}
                <h2 class="card-title form-title">
                    <span class="title-new">Add a dog</span>
                    <span class="title-edit">Edit dog</span>
                </h2>

                <label class="field f-name">
                    <span>Name</span>
                    <input class="input" type="text" name="name" id="name" placeholder="e.g. Bello" required>
                </label>

                <label class="field f-birth">
                    <span>Date of birth</span>
                    <input class="input" type="date" name="birth_date" id="birth_date" required>
                </label>

                <label class="field f-weight">
                    <span>Weight (kg)</span>
                    <input class="input" type="number" step="0.1" min="0" name="weight_kg" id="weight_kg" required>
                </label>

                <label class="field f-size">
                    <span>Size (cm)</span>
                    <input class="input" type="number" min="0" name="size_cm" id="size_cm" required>
                </label>

                <fieldset class="field f-vacc" id="rabies-vaccination">
                    <legend>Rabies vaccination</legend>
                    <div class="toggle">
                        <label>
                            <input type="radio" name="rabies_vaccinated" value="1" required>
                            <span>Yes</span>
                        </label>
                        <label>
                            <input type="radio" name="rabies_vaccinated" value="0">
                            <span>No</span>
                        </label>
                    </div>
                </fieldset>

                <label class="field f-breed">
                    <span>Breed</span>
                    <input class="input" type="text" name="breed" id="breed" placeholder="e.g. Labrador" required>
                </label>

                <label class="field f-desc">
                    <span>Description</span>
                    <textarea class="input" maxlength="200" rows="4" id="description" name="description"
                        placeholder="What makes this dog special?" required></textarea>
                </label>
                <p id="character-count"></p>

                <label class="field f-file">
                    <span>Photo or document</span>
                    <input class="input" type="file" id="dog_file" name="dog_file">
                </label>

                <button id="save" class="button-primary" type="submit">Save</button>
                <button id="buttonDel" class="deleteButton button-danger" name="deleteButton" type="button">Delete</button>
            </form>

            {{-- ------------------------------------------------ Dog list --}}
            <section class="dogs" id="showDog">
                @forelse ($dogs as $dog)
                    @php
                        $pic = $dogFiles->first(
                            fn ($file) => $file->dog_id == $dog->id && str_starts_with($file->file_type, 'image/')
                        );
                    @endphp

                    <label class="card dog-card">
                        <input hidden id="dog-{{ $dog->id }}" name="selector" class="checked" type="radio"
                            value="{{ $dog->id }}"
                            data-id="{{ $dog->id }}"
                            data-name="{{ $dog->name }}"
                            data-birth_date="{{ $dog->birth_date }}"
                            data-weight_kg="{{ $dog->weight_kg }}"
                            data-size_cm="{{ $dog->size_cm }}"
                            data-rabies-vaccinated="{{ $dog->rabies_vaccinated === null ? '' : (int) $dog->rabies_vaccinated }}"
                            data-breed="{{ $dog->breed }}"
                            data-description="{{ $dog->description }}">

                        @if ($pic)
                            <img class="doggoPic" src="{{ asset('storage/' . $pic->file_path) }}" alt="{{ $dog->name }}">
                        @else
                            <div class="doggoPic placeholder" aria-hidden="true">{{ mb_substr($dog->name, 0, 1) }}</div>
                        @endif

                        <div class="dog-head">
                            <h3>{{ $dog->name }}</h3>
                            <p class="breed">{{ $dog->breed }}</p>
                        </div>

                        <dl class="facts">
                            <div>
                                <dt>Born</dt>
                                <dd>{{ \Carbon\Carbon::parse($dog->birth_date)->format('j M Y') }}</dd>
                            </div>
                            <div>
                                <dt>Weight</dt>
                                <dd>{{ $dog->weight_kg }} kg</dd>
                            </div>
                            <div>
                                <dt>Size</dt>
                                <dd>{{ $dog->size_cm }} cm</dd>
                            </div>
                            <div>
                                <dt>Rabies</dt>
                                <dd>
                                    @if ($dog->rabies_vaccinated)
                                        <span class="badge yes">Vaccinated</span>
                                    @else
                                        <span class="badge no">Not vaccinated</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        <div class="description">{!! Str::markdown($dog->description, [
                            'html_input' => 'strip',
                            'allow_unsafe_links' => false,
                        ]) !!}</div>

                        <a class="plan-link" href="/feed/{{ $dog->id }}">Feeding plan &rarr;</a>
                    </label>
                @empty
                    <div class="card empty">
                        <h3>No dogs yet</h3>
                        <p>Add your first dog with the form.</p>
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</body>

</html>
