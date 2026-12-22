@extends('admin.layouts.app')
@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="container">

                <div class="card">
                    <div class="card-header">
                        <h4>Add State</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.state.store') }}" method="POST">

                            @csrf

                            {{-- Division --}}
                            <div class="row mb-4 align-items-center">
                                <label for="division_id" class="col-sm-2 col-form-label text-secondary">
                                    Division
                                </label>

                                <div class="col-sm-10">
                                    <select name="division_id" id="division_id" class="form-control">

                                        <option>Select Division</option>

                                        @foreach ($divisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->division_name }}</option>
                                        @endforeach

                                    </select>

                                    @error('division_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- District --}}
                            <div class="row mb-4 align-items-center">
                                <label for="district_id" class="col-sm-2 col-form-label text-secondary">
                                    District
                                </label>

                                <div class="col-sm-10">

                                    <select name="district_id" id="district_id" class="form-select">
                                        <option value="">Select Subcategory</option>
                                    </select>

                                    @error('district_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- State Name --}}
                            <div class="row mb-4 align-items-center">
                                <label for="state_name" class="col-sm-2 col-form-label text-secondary">
                                    State Name
                                </label>

                                <div class="col-sm-10">
                                    <input type="text" name="state_name" id="state_name" value="{{ old('state_name') }}"
                                        class="form-control" placeholder="Enter State Name">


                                    @error('state_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Buttons --}}
                            <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">
                                        Save State
                                    </button>

                                    <a href="{{ route('admin.state.index') }}" class="btn btn-secondary">
                                        Back
                                    </a>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                $('select[name="division_id"]').on('change', function() {
                    var division_id = $(this).val();
                    if (division_id) {
                        $.ajax({
                            url: "{{ url('/admin/division/ajax') }}/" + division_id,
                            type: "GET",
                            dataType: "json",
                            success: function(data) {
                                $('select[name="district_id"]').html('');
                                var d = $('select[name="district_id"]').empty();
                                $.each(data, function(key, value) {
                                    $('select[name="district_id"]').append(
                                        '<option value="' + value.id + '">' + value
                                        .district_name + '</option>');
                                });
                            },
                        });
                    } else {
                        alert('danger');
                    }
                });
            });
           
        </script>
    @endpush
@endsection
