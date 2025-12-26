@isset($flight)
    @method('PUT')
    <input type="hidden" value="{{ $flight->id }}" name="id">
@endisset
@csrf

<div class="card-body border-top p-9">


    <div class="tab-content mt-5" id="myTabContent">

        <!-- Flight Number Input Group -->
        <div class="row mb-3">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.flight_number') }}</label>
            <div class="col-lg-8">
                <input type="text" name="flight_number" class="form-control form-control-lg form-control-solid"
                    placeholder="Enter Flight Number" value="{{ old('flight_number', $flight->flight_number ?? '') }}">
            </div>
        </div>
        <!-- Flight Date Input Group -->
        <div class="row mb-3">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.flight_date') }}</label>
            <div class="col-lg-8">
                <input type="date" name="flight_date" class="form-control form-control-lg form-control-solid"
                    placeholder="Select Flight Date" value="{{ old('flight_date', $flight->flight_date ?? '') }}">
            </div>
        </div>

        <!-- Flight Date Input Group -->
        <div class="row mb-3">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.time') }}</label>
            <div class="col-lg-8">
                <input type="time" name="time" class="form-control form-control-lg form-control-solid"
                    placeholder="Select Flight time" value="{{ old('time', $flight->time ?? '') }}">
            </div>
        </div>


        <!-- Passengers Input Group -->
        <div class="row mb-3">
            <label class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.passengers') }}</label>
            <div class="col-lg-8">
                <input type="number" name="passengers" class="form-control form-control-lg form-control-solid"
                    placeholder="Enter Number of Passengers" value="{{ old('passengers', $flight->passengers ?? '') }}">
            </div>
        </div>


        <div class="row mb-3">
            <label for="country" class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.country') }}</label>
            <div class="col-lg-8">
                <select name="country_id" id="country" class="select2" onchange="toggleFields()">
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}"
                            {{ isset($flight) && $flight->country_id == $country->id ? 'selected' : '' }}>
                            {{ $country->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label for="city" class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.city') }}</label>
            <div class="col-lg-8">
                <select name="city_id" id="city" dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}" class="select2">

                </select>
            </div>
        </div>


        <div class="row mb-3">
            <label for="airport" class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.airport') }}</label>
            <div class="col-lg-8">
                <select name="airport_id" id="airport" class="select2"  >

                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}"
                            {{ isset($flight) && $flight->airport_id == $airport->id ? 'selected' : '' }}>
                            {{ $airport->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>


        <div class="row mb-3">
            <label for="airline" class="col-lg-4 col-form-label required fw-semibold fs-6">{{ __('lang.airline') }}</label>
            <div class="col-lg-8">
                <select name="airline_id" id="airline" class="select2"  >

                    @foreach ($airlines as $airline)
                        <option value="{{ $airline->id }}"
                            {{ isset($flight) && $flight->airline_id == $airline->id ? 'selected' : '' }}>
                            {{ $airline->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

    </div>


</div>


<script>
    const country = document.getElementById('country');
    // const airport = document.getElementById('airport');
    // const airline = document.getElementById('airline');

    function toggleFields() {
         country_id = country.value;
        //  airport_id =airport.value;
        //  airline_id = airline.value;

        if (country_id == '') {
            $('#city').empty();
            return;
        }
        $.ajax({
            url: "{{ url(App::getLocale() . '/api/cities/') }}/" + country_id,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#city').empty();
                $.each(data.data, function(key, value) {

                    $('#city').append('<option value="' + value.id +
                        '">' +
                        value.title + '</option>');
                })
            },
            error: function(error) {
                console.error(error);
            }
        });

    }
    toggleFields();
</script>
