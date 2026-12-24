@extends('admin.layouts.app')

@section('content')
    <div class="page-content">
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- Add Role Form -->
                    <div class="col-md-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Add New Role</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form action="{{ route('admin.all.role.store') }}" method="POST">
                                @csrf

                                <div class="card-body">

                                    <div class="row mb-3">
                                        <div class="col-sm-2">
                                            <label class="text-secondary fw-bold">Role Name</label>
                                        </div>

                                        <div class="col-sm-10">
                                            <select name="role_id" class="form-select" required>
                                                <option value="">Select Role</option>
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}">
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('role_id')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- All Permission --}}
                                    <div class="mb-3">
                                        <input type="checkbox" id="permission_all">
                                        <label for="permission_all">All Permission</label>
                                    </div>

                                    <hr>



                                    @foreach ($permission_groups as $group)
                                        <div class="row mb-3"><!-- // Start row -->
                                            <div class="col-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox">
                                                    <label class="form-check-label">
                                                        {{ $group->group_name }}
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-9">
                                              

                                                @foreach ($permissions as $permission)
                                                    <div class="form-check">
                                                        <label class="form-check-label">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="permissions[]" value="{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div><!-- // end row -->
                                    @endforeach


                                </div>

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                </div>

                            </form>

                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </div>
    </div>
    @push('scripts')
        <script>
            $('#permission_all').click(function() {
                if ($(this).is(':checked')) {
                    // check all the checkbox
                    $('input[type=checkbox]').prop('checked', true);
                } else {
                    // uncheck all the checkbox
                    $('input[type=checkbox]').prop('checked', false);
                }
            });

            // check permission by group
            function CheckPermissionByGroup(classname, checkthis) {
                const groupIdName = $("#" + checkthis.id);
                const classCheckBox = $('.' + classname + ' input');
                if (groupIdName.is(':checked')) {
                    // check all the checkbox
                    classCheckBox.prop('checked', true);
                } else {
                    // uncheck all the checkbox
                    classCheckBox.prop('checked', false);
                }
            }
        </script>
    @endpush
@endsection
